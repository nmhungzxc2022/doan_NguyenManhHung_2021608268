<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    /**
     * Show admin/instructor submission board for a single assignment.
     */
    public function index(Request $request, Lesson $lesson, Assignment $assignment): View
    {
        $user = $request->user();
        $isAdmin = $user && $user->role === 'admin';
        $isInstructor = $user && (int) $user->id === (int) $lesson->course->instructor_id;

        if (! $isAdmin && ! $isInstructor) {
            abort(403, 'Bạn không có quyền xem danh sách bài nộp này.');
        }

        if ((int) $assignment->lesson_id !== (int) $lesson->id) {
            abort(404);
        }

        $assignment->load(['lesson.course', 'submissions.user']);
        $submissions = $assignment->submissions()->with('user')->latest()->get();

        return view('admin.assignments.index', compact('lesson', 'assignment', 'submissions'));
    }

    /**
     * Handle assignment submission from a student.
     */
    public function submit(Request $request, Assignment $assignment)
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,zip', 'max:10240'],
        ]);

        $file = $validated['file'];
        $user = $request->user();
        $extension = $file->getClientOriginalExtension();
        $fileName = sprintf(
            'assignment_%d_user_%d_%s.%s',
            $assignment->id,
            $user->id,
            now()->format('YmdHis'),
            $extension
        );

        $storedPath = $file->storeAs('assignments', $fileName, 'public');

        $submission = AssignmentSubmission::create([
            'assignment_id' => $assignment->id,
            'user_id' => $user->id,
            'file_path' => $storedPath,
            'status' => 'submitted',
            'score' => null,
        ]);

        return redirect()
            ->route('lessons.show', $assignment->lesson_id)
            ->with('success', 'Bài tập đã được nộp thành công!');
    }

    /**
     * Download a submitted assignment file for instructors/admin.
     */
    public function download(Request $request, AssignmentSubmission $submission)
    {
        $user = $request->user();
        $lessonInstructorId = $submission->assignment?->lesson?->course?->instructor_id;
        $isAdmin = $user && $user->role === 'admin';
        $isInstructor = $user && $lessonInstructorId && (int) $user->id === (int) $lessonInstructorId;

        if (!$isAdmin && !$isInstructor) {
            abort(403, 'Bạn không có quyền tải bài nộp này.');
        }

        if (!Storage::disk('public')->exists($submission->file_path)) {
            abort(404, 'Không tìm thấy file bài nộp.');
        }

        return Storage::disk('public')->download($submission->file_path, basename($submission->file_path));
    }

    /**
     * Show the form for creating a new assignment.
     */
    public function create(Lesson $lesson): View
    {
        $user = auth()->user();
        $isAdmin = $user && $user->role === 'admin';
        $isInstructor = $user && (int) $user->id === (int) $lesson->course->instructor_id;

        if (! $isAdmin && ! $isInstructor) {
            abort(403, 'Bạn không có quyền tạo bài tập cho bài học này.');
        }

        return view('admin.assignments.create', compact('lesson'));
    }

    /**
     * Store a newly created assignment in database.
     */
    public function store(Request $request, Lesson $lesson)
    {
        $user = $request->user();
        $isAdmin = $user && $user->role === 'admin';
        $isInstructor = $user && (int) $user->id === (int) $lesson->course->instructor_id;

        if (! $isAdmin && ! $isInstructor) {
            abort(403, 'Bạn không có quyền tạo bài tập cho bài học này.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'due_date' => ['nullable', 'date_format:Y-m-d\TH:i'],
        ], [
            'title.required' => 'Tiêu đề bài tập không được để trống.',
            'title.string' => 'Tiêu đề bài tập phải là một chuỗi.',
            'title.max' => 'Tiêu đề bài tập không được vượt quá 255 ký tự.',
            'description.required' => 'Nội dung đề bài không được để trống.',
            'description.string' => 'Nội dung đề bài phải là một chuỗi.',
            'due_date.date_format' => 'Định dạng hạn nộp không hợp lệ.',
        ]);

        $assignment = Assignment::create([
            'lesson_id' => $lesson->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'due_date' => $validated['due_date'] ? now()->parse($validated['due_date']) : null,
        ]);

        return redirect()
            ->route('lessons.show', $lesson->id)
            ->with('success', "Bài tập '{$assignment->title}' đã được tạo thành công!");
    }

    /**
     * Show the form for editing the specified assignment.
     */
    public function edit(Lesson $lesson, Assignment $assignment): View
    {
        $user = auth()->user();
        $isAdmin = $user && $user->role === 'admin';
        $isInstructor = $user && (int) $user->id === (int) $lesson->course->instructor_id;

        if (! $isAdmin && ! $isInstructor) {
            abort(403, 'Bạn không có quyền chỉnh sửa bài tập này.');
        }

        if ((int) $assignment->lesson_id !== (int) $lesson->id) {
            abort(404);
        }

        return view('admin.assignments.edit', compact('lesson', 'assignment'));
    }

    /**
     * Update the specified assignment in database.
     */
    public function update(Request $request, Lesson $lesson, Assignment $assignment)
    {
        $user = $request->user();
        $isAdmin = $user && $user->role === 'admin';
        $isInstructor = $user && (int) $user->id === (int) $lesson->course->instructor_id;

        if (! $isAdmin && ! $isInstructor) {
            abort(403, 'Bạn không có quyền chỉnh sửa bài tập này.');
        }

        if ((int) $assignment->lesson_id !== (int) $lesson->id) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'due_date' => ['nullable', 'date_format:Y-m-d\TH:i'],
        ], [
            'title.required' => 'Tiêu đề bài tập không được để trống.',
            'title.string' => 'Tiêu đề bài tập phải là một chuỗi.',
            'title.max' => 'Tiêu đề bài tập không được vượt quá 255 ký tự.',
            'description.required' => 'Nội dung đề bài không được để trống.',
            'description.string' => 'Nội dung đề bài phải là một chuỗi.',
            'due_date.date_format' => 'Định dạng hạn nộp không hợp lệ.',
        ]);

        $assignment->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'due_date' => $validated['due_date'] ? now()->parse($validated['due_date']) : null,
        ]);

        return redirect()
            ->route('lessons.show', $lesson->id)
            ->with('success', "Bài tập '{$assignment->title}' đã được cập nhật thành công!");
    }

    /**
     * Delete the specified assignment from database.
     */
    public function destroy(Request $request, Lesson $lesson, Assignment $assignment)
    {
        $user = $request->user();
        $isAdmin = $user && $user->role === 'admin';
        $isInstructor = $user && (int) $user->id === (int) $lesson->course->instructor_id;

        if (! $isAdmin && ! $isInstructor) {
            abort(403, 'Bạn không có quyền xóa bài tập này.');
        }

        if ((int) $assignment->lesson_id !== (int) $lesson->id) {
            abort(404);
        }

        $assignmentTitle = $assignment->title;
        $assignment->delete();

        return redirect()
            ->route('lessons.show', $lesson->id)
            ->with('success', "Bài tập '{$assignmentTitle}' đã được xóa thành công!");
    }

    /**
     * Grade/Update score for a submission.
     */
    public function gradeSubmission(Request $request, Lesson $lesson, Assignment $assignment, AssignmentSubmission $submission)
    {
        $user = $request->user();
        $isAdmin = $user && $user->role === 'admin';
        $isInstructor = $user && (int) $user->id === (int) $lesson->course->instructor_id;

        if (! $isAdmin && ! $isInstructor) {
            abort(403, 'Bạn không có quyền chấm điểm bài nộp này.');
        }

        if ((int) $assignment->lesson_id !== (int) $lesson->id) {
            abort(404);
        }

        if ((int) $submission->assignment_id !== (int) $assignment->id) {
            abort(404);
        }

        $validated = $request->validate([
            'score' => ['required', 'numeric', 'min:0', 'max:10'],
        ], [
            'score.required' => 'Điểm số không được để trống.',
            'score.numeric' => 'Điểm số phải là một số.',
            'score.min' => 'Điểm số không được nhỏ hơn 0.',
            'score.max' => 'Điểm số không được lớn hơn 10.',
        ]);

        $submission->update([
            'score' => (float) $validated['score'],
            'status' => 'graded',
        ]);

        return redirect()
            ->route('admin.assignments.index', [$lesson, $assignment])
            ->with('success', 'Điểm số đã được cập nhật thành công!');
    }
}
