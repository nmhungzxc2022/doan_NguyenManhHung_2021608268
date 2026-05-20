<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QuizQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'question_text',
        'question_type',
        'order',
        'points',
        'explanation',
        'correct_answer_text',
    ];

    /**
     * Get the quiz that owns this question
     */
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Get all answers for this question
     */
    public function answers()
    {
        return $this->hasMany(QuizAnswer::class)->orderBy('order');
    }

    /**
     * Get the correct answer(s)
     */
    public function correctAnswers()
    {
        return $this->answers()->where('is_correct', true);
    }

    /**
     * Get student answers for this question
     */
    public function studentAnswers()
    {
        return $this->hasMany(StudentQuizAnswer::class, 'quiz_question_id');
    }
}

