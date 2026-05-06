<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, expand ENUM to include new values (keep 'paid' for now)
        DB::statement("ALTER TABLE `orders` MODIFY `status` ENUM('pending', 'paid', 'completed', 'failed') DEFAULT 'pending'");
        
        // Then, update existing 'paid' values to 'completed'
        DB::statement("UPDATE `orders` SET `status` = 'completed' WHERE `status` = 'paid'");
        
        // Finally, remove 'paid' from ENUM since no rows use it anymore
        DB::statement("ALTER TABLE `orders` MODIFY `status` ENUM('pending', 'completed', 'failed') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `orders` MODIFY `status` ENUM('pending', 'paid') DEFAULT 'pending'");
    }
};
