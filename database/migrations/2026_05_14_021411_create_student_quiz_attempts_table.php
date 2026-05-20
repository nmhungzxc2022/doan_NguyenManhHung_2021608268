<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('student_quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('quiz_id')->constrained('quizzes')->onDelete('cascade');
            $table->unsignedInteger('attempt_number')->default(1);
            $table->unsignedInteger('score')->nullable()->comment('Score out of 100');
            $table->unsignedInteger('total_points')->default(0)->comment('Total points achieved');
            $table->unsignedInteger('max_points')->default(0)->comment('Maximum possible points');
            $table->boolean('passed')->default(false);
            $table->dateTime('started_at')->nullable();
            $table->dateTime('submitted_at')->nullable();
            $table->unsignedInteger('time_taken')->nullable()->comment('Time taken in seconds');
            $table->timestamps();
            
            // Unique constraint: one attempt per user per quiz per attempt number
            $table->unique(['user_id', 'quiz_id', 'attempt_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_quiz_attempts');
    }
};
