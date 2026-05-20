<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentQuizAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'quiz_id',
        'attempt_number',
        'score',
        'total_points',
        'max_points',
        'passed',
        'started_at',
        'submitted_at',
        'time_taken',
    ];

    protected $casts = [
        'passed' => 'boolean',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    /**
     * Get the user who took this attempt
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the quiz that was attempted
     */
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Get all student answers for this attempt
     */
    public function answers()
    {
        return $this->hasMany(StudentQuizAnswer::class);
    }

    /**
     * Calculate and update the score for this attempt
     */
    public function calculateScore()
    {
        $answers = $this->answers()->with('quizAnswer')->get();
        $totalPoints = 0;
        $maxPoints = 0;

        foreach ($answers as $answer) {
            $question = $answer->quizQuestion;
            $maxPoints += $question->points;

            if ($answer->is_correct) {
                $totalPoints += $question->points;
            }
        }

        // Calculate percentage score (0-100)
        $score = $maxPoints > 0 ? round(($totalPoints / $maxPoints) * 100) : 0;
        
        // Check if passed (based on lesson's passing_score)
        $passingScore = $this->quiz->lesson->passing_score ?? 70;
        $passed = $score >= $passingScore;

        // Update the attempt
        $this->update([
            'score' => $score,
            'total_points' => $totalPoints,
            'max_points' => $maxPoints,
            'passed' => $passed,
            'submitted_at' => now(),
        ]);

        return $this;
    }

    /**
     * Get time taken as a human-readable format
     */
    public function getTimeTakenReadable()
    {
        if (!$this->time_taken) {
            return 'N/A';
        }

        $minutes = intval($this->time_taken / 60);
        $seconds = $this->time_taken % 60;

        return $minutes > 0 ? "{$minutes}' {$seconds}\"" : "{$seconds}\"";
    }
}

