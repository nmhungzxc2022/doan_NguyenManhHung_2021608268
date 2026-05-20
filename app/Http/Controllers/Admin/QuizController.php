<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Lesson;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    /**
     * Display quiz for a lesson
     */
    public function show(Lesson $lesson)
    {
        $quiz = $lesson->quiz;
        
        if (!$quiz) {
            return redirect()->route('admin.lessons.edit', $lesson)->with('info', 'Chưa có bài kiểm tra cho bài học này');
        }

        $questions = $quiz->questions()->with('answers')->get();
        return view('admin.quizzes.show', compact('quiz', 'lesson', 'questions'));
    }

    /**
     * Show the form for creating a new quiz
     */
    public function create(Lesson $lesson)
    {
        return view('admin.quizzes.create', compact('lesson'));
    }

    /**
     * Store a newly created quiz
     */
    public function store(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'time_limit' => 'nullable|integer|min:1',
            'is_inline_quiz' => 'nullable',
            'trigger_timestamp' => 'nullable|string',
        ]);

        // Handle checkbox - convert "1" or "on" to boolean true, otherwise false
        $validated['is_inline_quiz'] = !empty($validated['is_inline_quiz']);

        // If is_inline_quiz is true, trigger_timestamp is required
        if ($validated['is_inline_quiz'] && empty($validated['trigger_timestamp'])) {
            return redirect()->back()
                ->withErrors(['trigger_timestamp' => 'Thời gian dừng video là bắt buộc khi bật Quiz Nội Tuyến'])
                ->withInput();
        }

        // Parse comma-separated timestamps
        if (!empty($validated['trigger_timestamp'])) {
            $timestamps = array_map('trim', explode(',', $validated['trigger_timestamp']));
            $timestamps = array_filter($timestamps, fn($t) => is_numeric($t));
            $validated['trigger_timestamp'] = implode(',', $timestamps);
        }

        $quiz = $lesson->quiz ?? new Quiz();
        $quiz->fill([...$validated, 'lesson_id' => $lesson->id]);
        $quiz->save();

        return redirect()->route('admin.quizzes.edit', [$lesson, $quiz])
            ->with('success', 'Bài kiểm tra đã được tạo thành công!');
    }

    /**
     * Show the form for editing the quiz
     */
    public function edit(Lesson $lesson, Quiz $quiz)
    {
        $questions = $quiz->questions()->with('answers')->orderBy('order')->get();
        return view('admin.quizzes.edit', compact('quiz', 'lesson', 'questions'));
    }

    /**
     * Update the quiz
     */
    public function update(Request $request, Lesson $lesson, Quiz $quiz)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'time_limit' => 'nullable|integer|min:1',
            'is_inline_quiz' => 'nullable',
            'trigger_timestamp' => 'nullable|string',
        ]);

        // Handle checkbox - convert "1" or "on" to boolean true, otherwise false
        $validated['is_inline_quiz'] = !empty($validated['is_inline_quiz']);

        // If is_inline_quiz is true, trigger_timestamp is required
        if ($validated['is_inline_quiz'] && empty($validated['trigger_timestamp'])) {
            return redirect()->back()
                ->withErrors(['trigger_timestamp' => 'Thời gian dừng video là bắt buộc khi bật Quiz Nội Tuyến'])
                ->withInput();
        }

        // Parse comma-separated timestamps
        if (!empty($validated['trigger_timestamp'])) {
            $timestamps = array_map('trim', explode(',', $validated['trigger_timestamp']));
            $timestamps = array_filter($timestamps, fn($t) => is_numeric($t));
            $validated['trigger_timestamp'] = implode(',', $timestamps);
        }

        $quiz->update($validated);
        
        return redirect()->back()->with('success', 'Bài kiểm tra đã được cập nhật!');
    }

    /**
     * Publish the quiz
     */
    public function publish(Lesson $lesson, Quiz $quiz)
    {
        if ($quiz->questions->count() === 0) {
            return redirect()->back()->with('error', 'Phải có ít nhất 1 câu hỏi để công bố bài kiểm tra');
        }

        $quiz->update([
            'is_published' => true,
            'total_questions' => $quiz->questions->count(),
        ]);

        $lesson->update(['has_quiz' => true]);

        return redirect()->back()->with('success', 'Bài kiểm tra đã được công bố!');
    }

    /**
     * Unpublish the quiz
     */
    public function unpublish(Lesson $lesson, Quiz $quiz)
    {
        $quiz->update(['is_published' => false]);
        $lesson->update(['has_quiz' => false]);
        
        return redirect()->back()->with('success', 'Bài kiểm tra đã được ẩn!');
    }

    /**
     * Delete the quiz
     */
    public function destroy(Lesson $lesson, Quiz $quiz)
    {
        $quiz->delete();
        $lesson->update(['has_quiz' => false]);
        
        return redirect()->route('admin.lessons.edit', $lesson)
            ->with('success', 'Bài kiểm tra đã được xóa!');
    }

    /**
     * Reorder questions
     */
    public function reorderQuestions(Request $request, Lesson $lesson, Quiz $quiz)
    {
        // Accept both formats: question_ids array or questions array with id/order
        $validated = $request->validate([
            'questions' => 'required|array',
            'questions.*.id' => 'required|integer',
            'questions.*.order' => 'required|integer',
        ]);

        foreach ($validated['questions'] as $questionData) {
            QuizQuestion::where('id', $questionData['id'])
                ->where('quiz_id', $quiz->id)
                ->update(['order' => $questionData['order']]);
        }

        return response()->json(['success' => true, 'message' => 'Thứ tự câu hỏi đã được cập nhật']);
    }
}

