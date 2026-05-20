<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Lesson;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

class LessonController extends Controller
{
    private function uploadLessonVideo(Request $request): string
    {
        $videoFile = $request->file('video');

        if (! $videoFile) {
            return '';
        }

        // Video uploads can take longer than default PHP max_execution_time (60s).
        // Keep this request alive while streaming chunks to Cloudinary.
        if (function_exists('set_time_limit')) {
            @set_time_limit(0);
        }

        $uploadResponse = Cloudinary::uploadApi()->upload(
            $videoFile->getRealPath(),
            [
                'folder' => 'elearning-videos',
                'resource_type' => 'video',
                'timeout' => 0,
                'upload_timeout' => 0,
                'chunk_size' => 6000000,
            ]
        );

        return (string) ($uploadResponse['secure_url'] ?? '');
    }

    /**
     * Show the form for creating a new lesson.
     */
    public function create(Request $request): View
    {
        // Get all courses for the dropdown
        $courses = Course::all();
        
        // Get course_id from query parameter if provided
        $selectedCourseId = $request->query('course_id');
        
        return view('admin.lessons.create', compact('courses', 'selectedCourseId'));
    }

    /**
     * Store a newly created lesson in database.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate input data
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'video' => 'nullable|file|mimetypes:video/mp4,video/x-msvideo|max:524288', // 512MB max
            'content' => 'nullable|string',
            'order' => 'nullable|integer|min:1',
        ], [
            'course_id.required' => 'Vui lòng chọn khóa học',
            'course_id.exists' => 'Khóa học được chọn không tồn tại',
            'title.required' => 'Tên bài học không được để trống',
            'title.max' => 'Tên bài học không được vượt quá 255 ký tự',
            'video.mimetypes' => 'Video chỉ hỗ trợ định dạng MP4 hoặc AVI như: .mp4, .avi',
            'video.max' => 'Kích thước video không được vượt quá 512MB (video của bạn quá nặng)',
            'content.string' => 'Nội dung bài học phải là văn bản hợp lệ',
            'order.integer' => 'Thứ tự phải là một số nguyên',
            'order.min' => 'Thứ tự phải lớn hơn 0',
        ]);

        try {
            $course = Course::findOrFail($validated['course_id']);

            // Authorization: Only instructor of course OR admin can add lessons
            if (auth()->user()->role !== 'admin' && auth()->id() !== $course->instructor_id) {
                return redirect()->route('courses.show', $course->id)
                    ->with('error', 'Bạn không có quyền thêm bài học vào khóa học này.');
            }
            
            // Auto-increment order if not provided
            if (!isset($validated['order']) || is_null($validated['order'])) {
                $validated['order'] = ($course->lessons()->max('order') ?? 0) + 1;
            }

            $hasVideo = $request->hasFile('video');
            $content = $validated['content'] ?? null;

            if (! $hasVideo && blank($content)) {
                return back()
                    ->withInput()
                    ->with('error', 'Vui lòng tải video hoặc nhập nội dung lý thuyết cho bài học.');
            }

            $videoUrl = '';
            if ($hasVideo) {
                $videoUrl = $this->uploadLessonVideo($request);

                if ($videoUrl === '') {
                    throw new \RuntimeException('Cloudinary không trả về secure_url hợp lệ.');
                }
            }

            // Normalize title: remove leading "Bài {number}:" if user pasted a prefixed title
            $title = preg_replace('/^\s*Bài\s*\d+\s*:\s*/iu', '', $validated['title']);

            // Create lesson
            $lesson = Lesson::create([
                'course_id' => $validated['course_id'],
                'title' => $title,
                'type' => $hasVideo ? 'video' : 'text',
                'video_url' => $videoUrl !== '' ? $videoUrl : null,
                'content' => $content,
                'order' => $validated['order'],
            ]);

            return redirect()->route('courses.show', $course->id)
                ->with('success', "Bài học '{$lesson->title}' đã được tạo thành công!");
                
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi upload video: ' . $e->getMessage());
        }
    }

    /**
     * Display a specific lesson with video playback.
     * Authorization: Admin, Instructor of the course, or Student who purchased the course.
     * Also applies quiz blocking logic - student must pass quiz before accessing next lesson.
     */
    public function show(Lesson $lesson): View
    {
        $course = $lesson->course;
        $course->load('lessons');

        // Authorization check
        $user = auth()->user();
        
        // Allow: Admin or Instructor of the course
        $isAuthorized = $user->role === 'admin' || $user->id === $course->instructor_id;
        
        // Allow: Student who has a completed order for this course
        if (!$isAuthorized && $user->role === 'student') {
            $hasPurchased = $user->orders()
                ->where('course_id', $course->id)
                ->where('status', 'completed')
                ->exists();
            
            $isAuthorized = $hasPurchased;
        }

        // Redirect if not authorized
        if (!$isAuthorized) {
            return redirect()->route('courses.show', $course->id)
                ->with('error', 'Bạn không có quyền xem bài học này. Vui lòng mua khóa học trước.');
        }

        $nonInlineQuiz = null;
        $quizAttempt = null;
        if ($lesson->quiz && $lesson->quiz->is_published && ! $lesson->quiz->is_inline_quiz) {
            $nonInlineQuiz = $lesson->quiz;
            $quizAttempt = $nonInlineQuiz->attempts()
                ->where('user_id', $user->id)
                ->whereNotNull('submitted_at')
                ->latest('submitted_at')
                ->first();
        }

        $assignments = $lesson->assignments()
            ->with(['submissions' => function ($query) use ($user) {
                $query->where('user_id', $user->id)->latest();
            }])
            ->latest()
            ->get();

        // === Quiz Blocking Logic (SCORM-style) ===
        // Check if user must complete quiz from previous lesson before accessing this lesson
        if ($user->role === 'student') {
            // Get lessons ordered by order
            $lessonsInOrder = $course->lessons()->orderBy('order')->get();
            $currentLessonIndex = $lessonsInOrder->search(function ($l) use ($lesson) {
                return $l->id === $lesson->id;
            });

            // If not the first lesson, check if previous lesson has a quiz that must be completed
            if ($currentLessonIndex > 0) {
                $previousLesson = $lessonsInOrder[$currentLessonIndex - 1];
                
                if ($previousLesson->has_quiz && $previousLesson->quiz) {
                    $quiz = $previousLesson->quiz;
                    
                    // Check if quiz is published
                    if ($quiz->is_published) {
                        // Check if user has passed this quiz
                        if (!$quiz->isPassedByUser($user->id)) {
                            return redirect()->route('lessons.index', $course->id)
                                ->with('error', "Bạn phải hoàn thành bài kiểm tra của bài '{$previousLesson->title}' trước khi xem bài này.");
                        }
                    }
                }
            }
        }

        // Get inline quizzes for this lesson
        // A lesson can have one quiz that can be triggered at multiple timestamps
        // Parse comma-separated trigger_timestamp values to create multiple quiz instances
        // Each timestamp gets its corresponding question (timestamp 1 → question 1, etc.)
        $inlineQuizzes = collect([]);
        if ($lesson->quiz && $lesson->quiz->is_inline_quiz && $lesson->quiz->is_published) {
            $lesson->quiz->load('questions.answers');
            
            // Parse comma-separated timestamps
            $timestamps = [];
            if (!empty($lesson->quiz->trigger_timestamp)) {
                $timestampStr = $lesson->quiz->trigger_timestamp;
                $timestamps = array_map('intval', array_filter(
                    array_map('trim', explode(',', $timestampStr)),
                    fn($t) => is_numeric($t)
                ));
            }
            
            // Get questions sorted by order (use already-loaded relationships so answers are included)
            $allQuestions = $lesson->quiz->questions->sortBy('order')->values()->all();
            
            // Create a quiz instance for each timestamp with its corresponding question
            if (!empty($timestamps)) {
                foreach ($timestamps as $index => $timestamp) {
                    $quizArray = $lesson->quiz->toArray();
                    $quizArray['trigger_timestamp'] = $timestamp; // Set individual timestamp
                    
                    // Assign the question at this index (e.g., timestamp[0] gets question[0])
                    if ($index < count($allQuestions)) {
                        $question = $allQuestions[$index];
                        $quizArray['questions'] = [$question->toArray()];
                    } else {
                        // If there are more timestamps than questions, repeat from the first question
                        $question = $allQuestions[0] ?? null;
                        $quizArray['questions'] = $question ? [$question->toArray()] : [];
                    }
                    
                    $inlineQuizzes->push($quizArray);
                }
            } else {
                // Fallback: if no timestamps, include the quiz as-is (shouldn't happen if validated correctly)
                $inlineQuizzes = collect([$lesson->quiz->toArray()]);
            }
        }

        return view('lessons.show', compact('lesson', 'course', 'inlineQuizzes', 'nonInlineQuiz', 'quizAttempt', 'assignments'));
    }

    /**
     * Show the edit form for a lesson.
     */
    public function edit(Lesson $lesson): View
    {
        $this->authorizeLessonManagement($lesson);

        $courses = Course::all();

        return view('admin.lessons.edit', compact('lesson', 'courses'));
    }

    /**
     * Update an existing lesson.
     */
    public function update(Request $request, Lesson $lesson): RedirectResponse
    {
        $this->authorizeLessonManagement($lesson);

        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'video' => 'nullable|file|mimetypes:video/mp4,video/x-msvideo|max:524288',
            'content' => 'nullable|string',
            'order' => 'nullable|integer|min:1',
        ], [
            'course_id.required' => 'Vui lòng chọn khóa học',
            'course_id.exists' => 'Khóa học được chọn không tồn tại',
            'title.required' => 'Tên bài học không được để trống',
            'title.max' => 'Tên bài học không được vượt quá 255 ký tự',
            'video.mimetypes' => 'Video chỉ hỗ trợ định dạng MP4 hoặc AVI như: .mp4, .avi',
            'video.max' => 'Kích thước video không được vượt quá 512MB (video của bạn quá nặng)',
            'content.string' => 'Nội dung bài học phải là văn bản hợp lệ',
            'order.integer' => 'Thứ tự phải là một số nguyên',
            'order.min' => 'Thứ tự phải lớn hơn 0',
        ]);

        try {
            $course = Course::findOrFail($validated['course_id']);
            $hasVideo = $request->hasFile('video');
            $content = $validated['content'] ?? null;

            if (! $hasVideo && blank($content) && blank($lesson->video_url) && blank($lesson->content)) {
                return back()
                    ->withInput()
                    ->with('error', 'Vui lòng tải video hoặc nhập nội dung lý thuyết cho bài học.');
            }

            $videoUrl = $lesson->video_url;
            $type = $lesson->type;

            if ($hasVideo) {
                $videoUrl = $this->uploadLessonVideo($request);

                if ($videoUrl === '') {
                    throw new \RuntimeException('Cloudinary không trả về secure_url hợp lệ.');
                }

                $type = 'video';
            } elseif (blank($videoUrl)) {
                $type = 'text';
            }

            $lesson->update([
                'course_id' => $validated['course_id'],
                // Normalize title on update as well
                'title' => preg_replace('/^\s*Bài\s*\d+\s*:\s*/iu', '', $validated['title']),
                'video_url' => $videoUrl,
                'content' => $content,
                'type' => $type,
                'order' => $validated['order'] ?? $lesson->order,
            ]);

            return redirect()->route('lessons.show', $lesson->id)
                ->with('success', 'Bài học đã được cập nhật thành công!');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi cập nhật bài học: ' . $e->getMessage());
        }
    }

    private function authorizeLessonManagement(Lesson $lesson): void
    {
        $user = auth()->user();

        abort_unless(
            $user->role === 'admin' || $user->id === $lesson->course->instructor_id,
            403
        );
    }
}
