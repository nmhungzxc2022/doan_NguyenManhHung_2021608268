<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentQuizAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_quiz_attempt_id',
        'quiz_question_id',
        'quiz_answer_id',
        'short_answer_text',
        'is_correct',
        'points_earned',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'selected_answer_ids' => 'array',
    ];

    /**
     * Get the student attempt that owns this answer
     */
    public function studentAttempt()
    {
        return $this->belongsTo(StudentQuizAttempt::class);
    }

    /**
     * Get the quiz question
     */
    public function quizQuestion()
    {
        return $this->belongsTo(QuizQuestion::class, 'quiz_question_id');
    }

    /**
     * Get the selected answer (if multiple choice)
     */
    public function quizAnswer()
    {
        return $this->belongsTo(QuizAnswer::class, 'quiz_answer_id');
    }
}

