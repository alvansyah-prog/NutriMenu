<?php

use Database\Seeders\RevisiMakananUmumAgustus2026Seeder;
use Database\Seeders\SeederMigrasi;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Daftar PDF (64 bahan, migration 2026_08_06_000005) masih kebanyakan
     * per golongan (mis. 15 bahan Rendah Lemak tercentang sekaligus).
     * RevisiMakananUmumAgustus2026Seeder::daftarMakananUmum() sudah
     * dipersempit ke 7 bahan paling umum (1 per golongan, Nabati 2). Jalankan
     * ulang seeder itu (idempotent — akan hapus baris lama yang tidak ada di
     * daftar baru), lalu aktifkan kembali auto-centang di
     * PerencanaanController::store() supaya Perencanaan baru otomatis
     * pre-check bahan yang paling umum saja.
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
