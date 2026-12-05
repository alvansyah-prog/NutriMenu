<?php

use Database\Seeders\RevisiMakananUmumAgustus2026Seeder;
use Database\Seeders\SeederMigrasi;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Migration 2026_08_06_000004 mengisi Bahan Makanan Umum dengan SEMUA
     * bahan aktif (200 bahan) — terlalu banyak, bikin auto-centang di
     * Perencanaan kelihatan aneh (satu golongan bisa 20-30 checkbox
     * tercentang sekaligus). RevisiMakananUmumAgustus2026Seeder sudah
     * diperbarui supaya HANYA memakai daftar singkat dari PDF halaman 1 —
     * migration ini menjalankan ulang seeder yang sudah diperbarui itu
     * (idempotent, dan sekarang juga membersihkan baris lama yang tidak ada
     * di daftar singkat).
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
