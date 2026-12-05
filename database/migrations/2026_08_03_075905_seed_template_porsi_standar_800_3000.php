<?php

use Database\Seeders\TemplatePorsiSeeder;
use Database\Seeders\SeederMigrasi;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Menjalankan ulang TemplatePorsiSeeder (lihat isinya) supaya Template
     * Porsi "Standar 800-3000 kkal" otomatis terisi begitu `php artisan
     * migrate` dijalankan — baik di database yang sudah ada (lewat migration
     * ini) maupun instalasi baru (lewat DatabaseSeeder yang juga memanggil
     * seeder yang sama). Aman dijalankan berkali-kali — updateOrCreate.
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
