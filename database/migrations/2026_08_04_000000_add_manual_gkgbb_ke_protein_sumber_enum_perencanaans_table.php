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
        $this->setPilihan(['otomatis', 'manual', 'manual_gkgbb']);
    }

    public function down(): void
    {
        $this->setPilihan(['otomatis', 'manual']);
    }

    /**
     * MySQL: kolom ENUM asli. PostgreSQL (Supabase): Laravel membuat enum
     * sebagai VARCHAR + CHECK constraint "perencanaans_protein_sumber_check",
     * jadi yang diganti constraint-nya.
     */
    private function setPilihan(array $pilihan): void
    {
        $daftar = "'" . implode("', '", $pilihan) . "'";

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE perencanaans DROP CONSTRAINT IF EXISTS perencanaans_protein_sumber_check');
            DB::statement("ALTER TABLE perencanaans ADD CONSTRAINT perencanaans_protein_sumber_check CHECK (protein_sumber IN ({$daftar}))");
        } else {
            DB::statement("ALTER TABLE perencanaans MODIFY COLUMN protein_sumber ENUM({$daftar}) NOT NULL DEFAULT 'otomatis'");
        }
    }
};
