<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Lesson;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;
use Illuminate\Http\Request;

class QuizQuestionController extends Controller
{
    private function normalizeText(?string $text): string
    {
        return mb_strtolower(trim(preg_replace('/\s+/u', ' ', (string) $text)));
    }

    /**
     * Show form to create question
     */
    public function create(Lesson $lesson, Quiz $quiz)
    {
        return view('admin.quizzes.questions.create', compact('lesson', 'quiz'));
    }

    /**
     * Store a new question
     */
    public function store(Request $request, Lesson $lesson, Quiz $quiz)
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'question_type' => 'required|in:single_choice,multiple_choice,true_false,short_answer',
            'points' => 'required|integer|min:1',
            'explanation' => 'nullable|string',
            'correct_answer_text' => 'nullable|string',
        ]);

        if ($validated['question_type'] === 'short_answer' && trim((string) $request->input('correct_answer_text')) === '') {
            return redirect()->back()
                ->withErrors(['correct_answer_text' => 'Bạn phải nhập đáp án chính xác cho câu tự luận ngắn.'])
                ->withInput();
        }

        $nextOrder = $quiz->questions()->max('order') + 1;

        $question = QuizQuestion::create([
            ...$validated,
            'quiz_id' => $quiz->id,
            'order' => $nextOrder,
            'correct_answer_text' => $validated['question_type'] === 'short_answer'
                ? trim((string) $request->input('correct_answer_text'))
                : null,
        ]);

        if ($validated['question_type'] === 'true_false') {
            $trueFalseCorrect = $request->input('true_false_correct');

            QuizAnswer::create([
                'quiz_question_id' => $question->id,
                'answer_text' => 'Đúng',
                'is_correct' => (string) $trueFalseCorrect === '1',
                'order' => 0,
            ]);

            QuizAnswer::create([
                'quiz_question_id' => $question->id,
                'answer_text' => 'Sai',
                'is_correct' => (string) $trueFalseCorrect === '0',
                'order' => 1,
            ]);
        } elseif (in_array($validated['question_type'], ['single_choice', 'multiple_choice'], true)) {
            $answerCount = 0;
            $hasCorrectAnswer = false;

            foreach ($request->input('answers', []) as $index => $answerData) {
                $answerText = trim((string) ($answerData['text'] ?? ''));
                if ($answerText === '') {
                    continue;
                }

                $isCorrect = !empty($answerData['is_correct']);
                $hasCorrectAnswer = $hasCorrectAnswer || $isCorrect;

                QuizAnswer::create([
                    'quiz_question_id' => $question->id,
                    'answer_text' => $answerText,
                    'is_correct' => $isCorrect,
                    'order' => $answerCount++,
                ]);
            }

            if (!$hasCorrectAnswer) {
                $question->answers()->delete();
                $question->delete();

                return redirect()->back()
                    ->withErrors(['answers' => 'Vui lòng chọn ít nhất 1 đáp án đúng.'])
                    ->withInput();
            }
        }

        return redirect()->route('admin.questions.edit', [$lesson, $quiz, $question])
            ->with('success', 'Câu hỏi đã được tạo!');
    }

    /**
     * Show form to edit question
     */
    public function edit(Lesson $lesson, Quiz $quiz, QuizQuestion $question)
    {
        $answers = $question->answers()->orderBy('order')->get();
        return view('admin.quizzes.questions.edit', compact('lesson', 'quiz', 'question', 'answers'));
    }

    /**
     * Update the question and its answers
     */
    public function update(Request $request, Lesson $lesson, Quiz $quiz, QuizQuestion $question)
    {
        if ($request->input('_action') === 'delete_question') {
            return $this->destroy($lesson, $quiz, $question);
        }

        $validated = $request->validate([
            'question_text' => 'required|string',
            'question_type' => 'required|in:single_choice,multiple_choice,true_false,short_answer',
            'points' => 'required|integer|min:1',
            'explanation' => 'nullable|string',
            'correct_answer_text' => 'nullable|string',
        ]);

        if ($validated['question_type'] === 'short_answer' && trim((string) $request->input('correct_answer_text')) === '') {
            return redirect()->back()
                ->withErrors(['correct_answer_text' => 'Bạn phải nhập đáp án chính xác cho câu tự luận ngắn.'])
                ->withInput();
        }

        $existingAnswers = $question->answers()->orderBy('order')->get();

        $question->update([
            'question_text' => $validated['question_text'],
            'question_type' => $validated['question_type'],
            'points' => $validated['points'],
            'explanation' => $validated['explanation'] ?? null,
            'correct_answer_text' => $validated['question_type'] === 'short_answer'
                ? trim((string) $request->input('correct_answer_text'))
                : null,
        ]);

        $question->answers()->delete();

        if ($validated['question_type'] === 'true_false') {
            $trueFalseCorrect = (string) $request->input('true_false_correct') === '1';

            QuizAnswer::create([
                'quiz_question_id' => $question->id,
                'answer_text' => 'Đúng',
                'is_correct' => $trueFalseCorrect,
                'order' => 0,
            ]);

            QuizAnswer::create([
                'quiz_question_id' => $question->id,
                'answer_text' => 'Sai',
                'is_correct' => !$trueFalseCorrect,
                'order' => 1,
            ]);
        } elseif (in_array($validated['question_type'], ['single_choice', 'multiple_choice'], true)) {
            $sourceAnswers = $request->input('answers', []);
            if (empty($sourceAnswers)) {
                $sourceAnswers = [];
                foreach ($existingAnswers as $existingAnswer) {
                    $sourceAnswers[] = [
                        'text' => $request->input("answer_text_{$existingAnswer->id}"),
                        'is_correct' => $request->has("answer_correct_{$existingAnswer->id}"),
                    ];
                }
            }

            $order = 0;
            $correctCount = 0;

            foreach ($sourceAnswers as $answerData) {
                $answerText = trim((string) ($answerData['text'] ?? ''));
                if ($answerText === '') {
                    continue;
                }

                $isCorrect = !empty($answerData['is_correct']);
                if ($validated['question_type'] === 'single_choice' && $isCorrect) {
                    $correctCount++;
                    $isCorrect = $correctCount === 1;
                } elseif ($isCorrect) {
                    $correctCount++;
                }

                QuizAnswer::create([
                    'quiz_question_id' => $question->id,
                    'answer_text' => $answerText,
                    'is_correct' => $isCorrect,
                    'order' => $order++,
                ]);
            }

            if ($correctCount === 0) {
                $question->delete();

                return redirect()->back()
                    ->withErrors(['answers' => 'Vui lòng chọn ít nhất 1 đáp án đúng.'])
                    ->withInput();
            }
        }

        return redirect()->back()->with('success', 'Câu hỏi và đáp án đã được cập nhật!');
    }

    /**
     * Delete the question
     */
    public function destroy(Lesson $lesson, Quiz $quiz, QuizQuestion $question)
    {
        $question->delete();

        // Reorder remaining questions
        $quiz->questions()->orderBy('order')->each(function ($q, $index) {
            $q->update(['order' => $index]);
        });

        return redirect()->route('admin.quizzes.edit', [$lesson, $quiz])
            ->with('success', 'Câu hỏi đã được xóa!');
    }
}

