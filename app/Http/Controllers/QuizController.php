<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\StudentQuizAttempt;
use App\Models\StudentQuizAnswer;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    use AuthorizesRequests;

    private function normalizeText(?string $text): string
    {
        return mb_strtolower(trim(preg_replace('/\s+/u', ' ', (string) $text)));
    }

    /**
     * Show quiz details and previous attempts
     */
    public function show(Quiz $quiz)
    {
        $userAttempts = $quiz->userAttempts(auth()->id())->latest('submitted_at')->get();
        $lesson = $quiz->lesson;
        $canAttempt = true;

        return view('quizzes.show', compact('quiz', 'lesson', 'userAttempts', 'canAttempt'));
    }

    /**
     * Start a new quiz attempt
     */
    public function start(Quiz $quiz)
    {
        $lesson = $quiz->lesson;

        $usedAttempts = $quiz->attempts()
            ->where('user_id', auth()->id())
            ->count();

        // Create new attempt
        $attemptNumber = $usedAttempts + 1;
        $attempt = StudentQuizAttempt::create([
            'user_id' => auth()->id(),
            'quiz_id' => $quiz->id,
            'attempt_number' => $attemptNumber,
            'started_at' => now(),
        ]);

        // Initialize student answers for all questions
        foreach ($quiz->questions as $question) {
            StudentQuizAnswer::create([
                'student_quiz_attempt_id' => $attempt->id,
                'quiz_question_id' => $question->id,
            ]);
        }

        return redirect()->route('quizzes.attempt', [$quiz, $attempt])->with('success', 'Bắt đầu bài kiểm tra!');
    }

    /**
     * Display quiz attempt form
     */
    public function attempt(Quiz $quiz, StudentQuizAttempt $attempt)
    {
        $this->authorize('take', [$quiz, $attempt]);

        if ((int) $attempt->quiz_id !== (int) $quiz->id) {
            abort(404);
        }

        if ($attempt->submitted_at) {
            return redirect()->route('quizzes.result', [$quiz, $attempt])->with('info', 'Bài kiểm tra này đã được nộp');
        }

        $questions = $quiz->questions()->with('answers')->get();
        $answers = $attempt->answers()->get()->keyBy('quiz_question_id');

        $startTime = $attempt->started_at;
        $timeLimit = $quiz->time_limit;

        return view('quizzes.attempt', compact('attempt', 'quiz', 'questions', 'answers', 'startTime', 'timeLimit'));
    }

    /**
     * Submit quiz answers
     */
    public function submit(Request $request, Quiz $quiz, StudentQuizAttempt $attempt)
    {
        $this->authorize('take', [$quiz, $attempt]);

        if ((int) $attempt->quiz_id !== (int) $quiz->id) {
            abort(404);
        }

        if ($attempt->submitted_at) {
            return redirect()->back()->with('error', 'Bài kiểm tra này đã được nộp');
        }

        $answers = $request->input('answers', []);

        // Process each answer
        foreach ($answers as $questionId => $answerData) {
            $question = $quiz->questions->find($questionId);
            if (!$question) continue;

            $studentAnswer = $attempt->answers()->where('quiz_question_id', $questionId)->first();
            if (!$studentAnswer) continue;

            if ($question->question_type === 'short_answer') {
                $submittedText = trim((string) ($answerData['text'] ?? ''));
                $correctText = $this->normalizeText($question->correct_answer_text);
                $isCorrect = $submittedText !== '' && $correctText !== ''
                    && $this->normalizeText($submittedText) === $correctText;

                $studentAnswer->update([
                    'short_answer_text' => $submittedText,
                    'is_correct' => $isCorrect,
                    'points_earned' => $isCorrect ? $question->points : 0,
                ]);
            } elseif ($question->question_type === 'multiple_choice') {
                $selectedAnswerIds = array_values(array_filter(array_map('intval', $answerData['answer_ids'] ?? [])));
                $correctAnswerIds = $question->answers->where('is_correct', true)->pluck('id')->sort()->values()->all();
                $normalizedSelected = $selectedAnswerIds;
                sort($normalizedSelected);
                $isCorrect = !empty($selectedAnswerIds) && $normalizedSelected === $correctAnswerIds;

                $studentAnswer->update([
                    'quiz_answer_id' => null,
                    'selected_answer_ids' => $selectedAnswerIds,
                    'short_answer_text' => null,
                    'is_correct' => $isCorrect,
                    'points_earned' => $isCorrect ? $question->points : 0,
                ]);
            } else {
                $selectedAnswerId = (int) ($answerData['answer_id'] ?? 0);
                $selectedAnswer = null;

                if ($question->question_type === 'true_false') {
                    $selectedAnswer = $selectedAnswerId === 1
                        ? $question->answers->firstWhere('is_correct', true)
                        : $question->answers->firstWhere('is_correct', false);
                } else {
                    $selectedAnswer = $selectedAnswerId ? $question->answers->firstWhere('id', $selectedAnswerId) : null;
                }

                $isCorrect = $selectedAnswer?->is_correct ?? false;

                $studentAnswer->update([
                    'quiz_answer_id' => $selectedAnswer?->id,
                    'selected_answer_ids' => null,
                    'short_answer_text' => null,
                    'is_correct' => $isCorrect,
                    'points_earned' => $isCorrect ? $question->points : 0,
                ]);
            }
        }

        // Calculate time taken
        $timeTaken = max(0, (int) round(now()->diffInSeconds($attempt->started_at, false)));
        $attempt->update(['time_taken' => $timeTaken]);

        // Calculate and update score
        $attempt->calculateScore();

        return redirect()->route('quizzes.result', [$quiz, $attempt])->with('success', 'Bài kiểm tra đã được nộp!');
    }

    /**
     * Display quiz result
     */
    public function result(Quiz $quiz, StudentQuizAttempt $attempt)
    {
        $this->authorize('view', [$quiz, $attempt]);

        if ((int) $attempt->quiz_id !== (int) $quiz->id) {
            abort(404);
        }

        if (!$attempt->submitted_at) {
            return redirect()->route('quizzes.attempt', [$quiz, $attempt])->with('error', 'Bài kiểm tra chưa được nộp');
        }

        $questions = $quiz->questions()->with(['answers', 'studentAnswers' => function($q) use ($attempt) {
            $q->where('student_quiz_attempt_id', $attempt->id);
        }])->get();

        $canReattempt = true;

        return view('quizzes.result', compact('attempt', 'quiz', 'questions', 'canReattempt'));
    }

    /**
     * Check answer via AJAX for inline video quiz
     * Expects: quiz_id, answer_id (or option_id)
     * Returns: JSON with success status and message
     */
    public function checkAnswer(Request $request)
    {
        $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'question_id' => 'required|exists:quiz_questions,id',
        ]);

        try {
            $quiz = Quiz::with(['questions.answers'])->findOrFail($request->quiz_id);
            $question = $quiz->questions->firstWhere('id', (int) $request->question_id);

            if (!$question) {
                return response()->json([
                    'success' => false,
                    'message' => 'Câu hỏi không hợp lệ.',
                ], 422);
            }

            $isCorrect = false;

            if ($question->question_type === 'short_answer') {
                $submittedText = $this->normalizeText($request->input('text', ''));
                $correctText = $this->normalizeText($question->correct_answer_text);
                $isCorrect = $submittedText !== '' && $correctText !== '' && $submittedText === $correctText;
            } elseif ($question->question_type === 'multiple_choice') {
                $selectedAnswerIds = array_values(array_filter(array_map('intval', $request->input('answer_ids', []))));
                $correctAnswerIds = $question->answers->where('is_correct', true)->pluck('id')->sort()->values()->all();
                sort($selectedAnswerIds);
                $isCorrect = !empty($selectedAnswerIds) && $selectedAnswerIds === $correctAnswerIds;
            } else {
                $answerId = (int) $request->input('answer_id');
                $answer = $question->answers->firstWhere('id', $answerId);
                $isCorrect = (bool) ($answer?->is_correct);
            }

            return response()->json([
                'success' => $isCorrect,
                'message' => $isCorrect ? 'Trả lời đúng!' : 'Trả lời sai. Vui lòng thử lại.',
                'is_correct' => $isCorrect,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra. Vui lòng thử lại.',
            ], 500);
        }
    }
}

