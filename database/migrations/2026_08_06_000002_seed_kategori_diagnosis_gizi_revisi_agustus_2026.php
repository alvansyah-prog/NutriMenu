<?php

use Database\Seeders\KategoriDiagnosisGiziSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Menjalankan ulang KategoriDiagnosisGiziSeeder (lihat isinya) supaya
     * baris revisi 6 Agustus 2026 otomatis terisi begitu `php artisan
     * migrate` dijalankan — baik di database yang sudah ada (lewat migration
     * ini) maupun instalasi baru (lewat DatabaseSeeder yang juga memanggil
     * seeder yang sama). Aman dijalankan berkali-kali — updateOrCreate.
     */
    public function up(): void
    {
        (new KategoriDiagnosisGiziSeeder())->run();
    }

    public function down(): void
    {
        // Sengaja tidak menghapus data saat rollback — ini konten operasional
        // (bisa sudah dipakai/direferensikan Perencanaan pasien), bukan
        // sekadar skema. Lihat migration seed_master_data_otomatis untuk
        // alasan yang sama.
    }
};
