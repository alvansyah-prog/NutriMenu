<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Sejak login pindah ke username, email tidak lagi wajib diisi.
        // Pakai raw SQL karena doctrine/dbal (dibutuhkan Blueprint::change()) tidak terinstall.
        DB::statement('ALTER TABLE `users` MODIFY `email` VARCHAR(255) NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `users` MODIFY `email` VARCHAR(255) NOT NULL');
    }
};
