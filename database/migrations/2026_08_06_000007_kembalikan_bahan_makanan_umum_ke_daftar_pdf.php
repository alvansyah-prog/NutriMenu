<?php

use Database\Seeders\RevisiMakananUmumAgustus2026Seeder;
use Database\Seeders\SeederMigrasi;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Migration 2026_08_06_000006 mempersempit Bahan Makanan Umum ke 7 bahan
     * paling umum — ternyata bukan itu yang diminta, harusnya balik ke
     * daftar PDF halaman 1 (64 bahan, versi migration 2026_08_06_000005).
     * RevisiMakananUmumAgustus2026Seeder::daftarMakananUmum() sudah
     * dikembalikan ke daftar 64 bahan itu — migration ini menjalankan ulang
     * seedernya (idempotent, otomatis hapus 7 baris versi sempit & isi ulang
     * dengan 64 bahan PDF). Auto-centang di PerencanaanController::store()
     * tetap aktif (tidak diubah lagi di sini).
     */
    public function up(): void
    {
        SeederMigrasi::jalankan(RevisiMakananUmumAgustus2026Seeder::class);
    }

    public function down(): void
    {
        // Sengaja tidak di-revert — konten operasional, bukan skema.
    }
};
