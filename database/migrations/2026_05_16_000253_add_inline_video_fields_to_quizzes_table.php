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
        Schema::table('quizzes', function (Blueprint $table) {
            $table->integer('trigger_timestamp')->nullable()->comment('Thời gian dừng video tính bằng giây');
            $table->boolean('is_inline_quiz')->default(false)->comment('Đánh dấu đây là quiz xuất hiện giữa video');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn('trigger_timestamp');
            $table->dropColumn('is_inline_quiz');
        });
    }
};
