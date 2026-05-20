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
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('customer_phone', 20)->nullable()->after('user_email');
            $table->string('customer_address')->nullable()->after('customer_phone');
            $table->string('payment_bank')->nullable()->after('notes');
            $table->string('payment_card_number')->nullable()->after('payment_bank');
            $table->string('payment_card_holder')->nullable()->after('payment_card_number');
            $table->string('payment_card_expiry', 20)->nullable()->after('payment_card_holder');
            $table->string('payment_otp', 20)->nullable()->after('payment_card_expiry');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn([
                'customer_phone',
                'customer_address',
                'payment_bank',
                'payment_card_number',
                'payment_card_holder',
                'payment_card_expiry',
                'payment_otp',
            ]);
        });
    }
};