<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Nilai default batas anjuran Natrium/Kalium/Kolesterol harian (umum, bukan
 * per-diagnosis) — dipakai kesimpulan Sesuai/Berlebih/Kurang di halaman Hasil
 * Food Recall. Hanya diisi kalau key-nya BELUM ada sama sekali (tidak
 * menimpa kalau dokter sudah pernah mengubahnya lewat Pengaturan).
 */
return new class extends Migration
{
    public function up(): void
    {
        $defaults = [
            'natrium_maks_mg' => 2000,
            'kalium_min_mg' => 4700,
            'kolesterol_maks_mg' => 300,
        ];

        foreach ($defaults as $key => $value) {
            if (!DB::table('pengaturans')->where('key', $key)->exists()) {
                DB::table('pengaturans')->insert([
                    'key' => $key,
                    'value' => $value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Tidak dihapus pada rollback — cukup biarkan, dokter bisa ubah/
        // kosongkan sendiri lewat halaman Pengaturan kalau perlu.
    }
};
