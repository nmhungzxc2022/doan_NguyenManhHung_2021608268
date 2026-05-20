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
        Schema::table('lessons', function (Blueprint $table) {
            // Quiz fields
            $table->unsignedInteger('max_attempts')->nullable()->default(3)->comment('Maximum quiz attempts allowed');
            $table->unsignedInteger('passing_score')->nullable()->default(70)->comment('Minimum score to pass (0-100)');
            $table->text('description')->nullable()->comment('Lesson description/content');
            $table->boolean('has_quiz')->default(false)->comment('Whether this lesson has a quiz');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->dropColumn(['max_attempts', 'passing_score', 'description', 'has_quiz']);
        });
    }
};
