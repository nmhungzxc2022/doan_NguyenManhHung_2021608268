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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            
            // Foreign key to orders
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            
            // Invoice identifiers
            $table->string('invoice_number')->unique();
            
            // Invoice details (snapshot from order at time of invoice creation)
            $table->string('user_name');
            $table->string('user_email');
            $table->string('course_title');
            $table->decimal('course_price', 12, 2);
            $table->decimal('total_amount', 12, 2);
            
            // Status: draft, issued, paid, cancelled
            $table->enum('status', ['draft', 'issued', 'paid', 'cancelled'])->default('issued');
            
            // Invoice dates
            $table->dateTime('issued_at')->nullable();
            $table->dateTime('due_at')->nullable();
            $table->dateTime('paid_at')->nullable();
            
            // Notes
            $table->text('notes')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
