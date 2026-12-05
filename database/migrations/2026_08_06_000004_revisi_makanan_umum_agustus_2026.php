<?php

use Database\Seeders\RevisiMakananUmumAgustus2026Seeder;
use Database\Seeders\SeederMigrasi;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Menjalankan RevisiMakananUmumAgustus2026Seeder — perbaikan nama
     * Golongan Lauk Hewani Lemak Sedang yang ke-edit manual, pembersihan
     * bahan rusak, pemindahan Sarden & Ayam dengan kulit ke Lemak Sedang,
     * penambahan bahan baru (nasi merah, nasi jagung, ikan per-spesies, dst)
     * sesuai revisi 6 Agustus 2026, dan pengisian awal Bahan Makanan Umum
     * (sebelumnya kosong) supaya Perencanaan baru otomatis pre-check bahan
     * yang relevan per slot. Aman dijalankan berkali-kali — updateOrCreate /
     * cek-dulu sebelum ubah.
     */
    public function up(): void
    {
        SeederMigrasi::jalankan(RevisiMakananUmumAgustus2026Seeder::class);
    }

    public function down(): void
    {
        // Sengaja tidak di-revert — ini perbaikan data & konten operasional
        // (Bahan/Makanan Umum bisa sudah dipakai/direferensikan Perencanaan
        // pasien), bukan sekadar skema.
    }
};
