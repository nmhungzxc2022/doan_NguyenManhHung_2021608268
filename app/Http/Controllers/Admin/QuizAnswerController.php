<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Lesson;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;
use Illuminate\Http\Request;

class QuizAnswerController extends Controller
{
    /**
     * Store a new answer
     */
    public function store(Request $request, Lesson $lesson, Quiz $quiz, QuizQuestion $question)
    {
        $validated = $request->validate([
            'answer_text' => 'required|string',
            'is_correct' => 'boolean',
        ]);

        $nextOrder = $question->answers()->max('order') + 1;

        QuizAnswer::create([
            ...$validated,
            'quiz_question_id' => $question->id,
            'order' => $nextOrder,
        ]);

        return redirect()->back()->with('success', 'Đáp án đã được thêm!');
    }

    /**
     * Update an answer
     */
    public function update(Request $request, Lesson $lesson, Quiz $quiz, QuizQuestion $question, QuizAnswer $answer)
    {
        $validated = $request->validate([
            'answer_text' => 'required|string',
            'is_correct' => 'boolean',
        ]);

        $answer->update($validated);

        // If this answer is marked as correct, unmark others (for single-choice questions)
        if ($validated['is_correct'] && $question->question_type === 'single_choice') {
            $question->answers()
                ->where('id', '!=', $answer->id)
                ->update(['is_correct' => false]);
        }

        return redirect()->back()->with('success', 'Đáp án đã được cập nhật!');
    }

    /**
     * Delete an answer
     */
    public function destroy(Lesson $lesson, Quiz $quiz, QuizQuestion $question, QuizAnswer $answer)
    {
        $answer->delete();

        // Reorder remaining answers
        $question->answers()->orderBy('order')->each(function ($a, $index) {
            $a->update(['order' => $index]);
        });

        return redirect()->back()->with('success', 'Đáp án đã được xóa!');
    }

    /**
     * Reorder answers
     */
    public function reorder(Request $request, Lesson $lesson, Quiz $quiz, QuizQuestion $question)
    {
        $request->validate([
            'answer_ids' => 'required|array',
        ]);

        foreach ($request->answer_ids as $order => $answerId) {
            QuizAnswer::where('id', $answerId)
                ->where('quiz_question_id', $question->id)
                ->update(['order' => $order]);
        }

        return response()->json(['success' => true]);
    }
}

