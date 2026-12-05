<?php

use Database\Seeders\TemplatePorsiSeeder;
use Database\Seeders\SeederMigrasi;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Menjalankan ulang TemplatePorsiSeeder (lihat seedRevisiDiagnosis di
     * dalamnya) supaya Template Porsi per-diagnosis (800-3000 kkal, revisi 6
     * Agustus 2026) otomatis terisi begitu `php artisan migrate` dijalankan —
     * baik di database yang sudah ada (lewat migration ini) maupun instalasi
     * baru (lewat DatabaseSeeder). Harus jalan SETELAH migration yang
     * menyeed KategoriDiagnosisGizi revisi Agustus 2026 (2026_08_06_000002)
     * karena datanya dibaca dari sana. Aman dijalankan berkali-kali —
     * updateOrCreate.
     */
    public function up(): void
    {
        SeederMigrasi::jalankan(TemplatePorsiSeeder::class);
    }

    public function down(): void
    {
        // Sengaja tidak menghapus Template Porsi saat rollback — data ini
        // konten operasional (bisa sudah dipakai/direferensikan Perencanaan
        // pasien), bukan sekadar skema. Lihat migration seed_master_data_otomatis
        // untuk alasan yang sama.
    }
};
