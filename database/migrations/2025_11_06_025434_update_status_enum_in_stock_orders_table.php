<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Update the ENUM values safely
        DB::statement("ALTER TABLE stock_orders MODIFY status ENUM('pending', 'approved', 'cancelled') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        // Revert back to old ENUM if needed
        DB::statement("ALTER TABLE stock_orders MODIFY status ENUM('pending', 'approved') NOT NULL DEFAULT 'pending'");
    }
};
