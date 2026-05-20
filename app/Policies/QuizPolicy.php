<?php

namespace App\Policies;

use App\Models\Quiz;
use App\Models\User;
use App\Models\StudentQuizAttempt;
use Illuminate\Auth\Access\Response;

class QuizPolicy
{
    /**
     * Determine whether the user can view the quiz (student access check)
     */
    public function view(User $user, Quiz $quiz): bool
    {
        // User must have purchased the course or be the instructor
        $lesson = $quiz->lesson;
        
        // Check if instructor owns this course
        if ($lesson->course->instructor_id === $user->id) {
            return true;
        }

        // Check if student has purchased the course
        return $lesson->course->orders()
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->exists();
    }

    /**
     * Admin only - view quiz for editing
     */
    public function edit(User $user, Quiz $quiz): bool
    {
        return $user->role === 'admin' || $quiz->lesson->course->instructor_id === $user->id;
    }

    /**
     * Admin only - update quiz
     */
    public function update(User $user, Quiz $quiz): bool
    {
        return $user->role === 'admin' || $quiz->lesson->course->instructor_id === $user->id;
    }

    /**
     * Check if user can take a quiz (student policy)
     */
    public function take(User $user, Quiz $quiz, ?StudentQuizAttempt $attempt = null): bool
    {
        // Check if can view quiz
        if (!$this->view($user, $quiz)) {
            return false;
        }

        // If checking a specific attempt, ensure it belongs to the user
        if ($attempt && $attempt->user_id !== $user->id) {
            return false;
        }

        return true;
    }

    /**
     * Check if user can view quiz result
     */
    public function viewResult(User $user, Quiz $quiz, StudentQuizAttempt $attempt): bool
    {
        // Check if this is the user's attempt
        if ($attempt->user_id !== $user->id) {
            return false;
        }

        // Check if user has access to the quiz
        return $this->view($user, $quiz);
    }

    /**
     * Admin only - delete quiz
     */
    public function delete(User $user, Quiz $quiz): bool
    {
        return $user->role === 'admin' || $quiz->lesson->course->instructor_id === $user->id;
    }
}

