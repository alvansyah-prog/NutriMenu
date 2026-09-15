<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Perbaikan bug: Golongan "Gol V — Buah" dan "Gol V — Gula" di seeder awal
 * ternyata kepakai nilai gizi yang sama persis dengan "Gol IV — Sayur (B)"
 * (25 kkal / 1g protein / 0g lemak / 5g karbo per porsi) — kelihatannya salah
 * copy-paste, karena Buah dan Gula seharusnya TIDAK punya protein sama
 * sekali (sesuai standar DBMP: gula murni & buah adalah exchange karbohidrat
 * sederhana). Akibatnya menambah porsi Buah/Gula di Perencanaan ikut menaikkan
 * total Protein, padahal seharusnya tidak.
 *
 * Golongan dipakai LIVE (bukan snapshot) di Perencanaan::hitungAktual() dan
 * FoodRecall::hitungAktual(), jadi perbaikan ini otomatis ikut mengoreksi
 * rencana pasien LAMA yang sudah pernah pakai bahan dari golongan ini —
 * dikonfirmasi ke dokter/pengguna sebelum dijalankan (bukan default aman
 * seperti kasus energi Gol II Lemak Sedang di migration sebelumnya).
 *
 * Nilai baru pakai standar DBMP yang umum dipakai per golongan (sebelumnya
 * spek gabungan "Buah & Gula" ditulis 50 kkal/0 protein/12g karbo sebagai
 * satu baris, di sini dipecah lagi per golongan-nya masing-masing):
 * - Buah: 40 kkal, 0 protein, 0 lemak, 10g karbo
 * - Gula: 50 kkal, 0 protein, 0 lemak, 12g karbo
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('golongans')
            ->where('nama', 'Gol V — Buah')->whereNull('sub')
            ->update(['energi' => 40, 'protein' => 0, 'lemak' => 0, 'karbo' => 10]);

        DB::table('golongans')
            ->where('nama', 'Gol V — Gula')->whereNull('sub')
            ->update(['energi' => 50, 'protein' => 0, 'lemak' => 0, 'karbo' => 12]);
    }

    public function down(): void
    {
        DB::table('golongans')
            ->where('nama', 'Gol V — Buah')->whereNull('sub')
            ->update(['energi' => 25, 'protein' => 1, 'lemak' => 0, 'karbo' => 5]);

        DB::table('golongans')
            ->where('nama', 'Gol V — Gula')->whereNull('sub')
            ->update(['energi' => 25, 'protein' => 1, 'lemak' => 0, 'karbo' => 5]);
    }
};
