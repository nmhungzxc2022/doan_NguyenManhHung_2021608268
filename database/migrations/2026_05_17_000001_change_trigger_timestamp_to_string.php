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
            // Change trigger_timestamp from integer to string to support comma-separated values
            $table->string('trigger_timestamp')->nullable()->change()->comment('Thời gian dừng video tính bằng giây (ngăn cách bằng dấu phẩy nếu có nhiều)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->integer('trigger_timestamp')->nullable()->change();
        });
    }
};
