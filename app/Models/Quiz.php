<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id',
        'title',
        'description',
        'total_questions',
        'time_limit',
        'is_published',
        'trigger_timestamp',
        'is_inline_quiz',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'is_inline_quiz' => 'boolean',
    ];

    /**
     * Get the lesson that owns this quiz
     */
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Get all questions for this quiz
     */
    public function questions()
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('order');
    }

    /**
     * Get all answers for this quiz (through questions)
     */
    public function answers()
    {
        return QuizAnswer::whereHas('question', function ($query) {
            $query->where('quiz_id', $this->id);
        });
    }

    /**
     * Get all student attempts for this quiz
     */
    public function attempts()
    {
        return $this->hasMany(StudentQuizAttempt::class);
    }

    /**
     * Get student attempts for a specific user
     */
    public function userAttempts($userId)
    {
        return $this->attempts()->where('user_id', $userId)->orderByDesc('attempt_number');
    }

    /**
     * Get the best attempt for a user
     */
    public function bestAttemptByUser($userId)
    {
        return $this->userAttempts($userId)->where('passed', true)->first() 
            ?? $this->userAttempts($userId)->orderByDesc('score')->first();
    }

    /**
     * Check if user has passed this quiz
     */
    public function isPassedByUser($userId)
    {
        return $this->attempts()
            ->where('user_id', $userId)
            ->where('passed', true)
            ->exists();
    }

    /**
     * Get number of remaining attempts for user
     */
    public function getRemainingAttempts($userId)
    {
        $lesson = $this->lesson;
        if (!$lesson->max_attempts) {
            return null; // Unlimited attempts
        }

        $usedAttempts = $this->attempts()
            ->where('user_id', $userId)
            ->count();

        return max(0, $lesson->max_attempts - $usedAttempts);
    }
}

