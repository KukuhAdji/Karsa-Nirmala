<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Align existing database schema with the Karsa Nirmala ERD diagram
     * without losing existing application records.
     */
    public function up(): void
    {
        Schema::dropIfExists('activity_logs');

        if (Schema::hasTable('migrations')) {
            DB::table('migrations')
                ->where('migration', '2026_05_31_080422_create_activity_logs_table')
                ->delete();
        }

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            if (Schema::hasColumns('users', ['bank_sampah_id', 'role', 'avatar', 'remember_token'])) {
                DB::statement('ALTER TABLE `users` MODIFY COLUMN `bank_sampah_id` BIGINT UNSIGNED NULL AFTER `id`');
                DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` VARCHAR(255) NOT NULL DEFAULT 'user' AFTER `remember_token`");
                DB::statement('ALTER TABLE `users` MODIFY COLUMN `avatar` VARCHAR(255) NULL AFTER `role`');
            }

            if (Schema::hasColumns('bank_sampahs', ['qris_image', 'waste_type'])) {
                DB::statement('ALTER TABLE `bank_sampahs` MODIFY COLUMN `qris_image` VARCHAR(255) NULL AFTER `waste_type`');
            }

            if (Schema::hasColumns('marketplace_orders', ['payment_proof', 'status'])) {
                DB::statement('ALTER TABLE `marketplace_orders` MODIFY COLUMN `payment_proof` VARCHAR(255) NULL AFTER `status`');
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Column positions and cleanup of unused activity_logs table require no destructive rollback.
    }
};
