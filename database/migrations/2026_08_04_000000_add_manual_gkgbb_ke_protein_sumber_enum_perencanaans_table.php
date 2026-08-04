<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * protein_sumber sudah divalidasi controller boleh bernilai 'manual_gkgbb'
     * (protein manual g/kgBB) tapi enum kolomnya di DB belum pernah diperbarui,
     * sehingga MySQL truncate nilai itu jadi string kosong dan insert gagal
     * (SQLSTATE 01000 Data truncated for column 'protein_sumber').
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE perencanaans MODIFY COLUMN protein_sumber ENUM('otomatis', 'manual', 'manual_gkgbb') NOT NULL DEFAULT 'otomatis'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE perencanaans MODIFY COLUMN protein_sumber ENUM('otomatis', 'manual') NOT NULL DEFAULT 'otomatis'");
    }
};
