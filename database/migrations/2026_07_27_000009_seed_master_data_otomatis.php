<?php

use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Menjadikan seluruh data master (Golongan, Bahan, Waktu Makan, Standar
     * Kalori, Edukasi, Ide Masakan, Lokasi Praktik, Pengaturan, Kategori
     * Diagnosis Gizi, Modifikasi Diet, Faktor Stres, akun admin default)
     * otomatis terisi begitu `php artisan migrate` dijalankan di instalasi
     * baru — tidak perlu langkah `php artisan db:seed` terpisah lagi.
     *
     * Diletakkan sebagai migration TERAKHIR supaya semua tabel master sudah
     * pasti ada saat seeder dijalankan. Aman dijalankan berkali-kali —
     * seluruh seeder di baliknya memakai updateOrCreate, jadi menjalankan
     * `migrate` ulang di database yang sudah terisi (seperti sekarang)
     * tidak akan menduplikasi data, hanya menyamakan/memperbarui nilainya.
     */
    public function up(): void
    {
        (new DatabaseSeeder())->run();
    }

    public function down(): void
    {
        // Sengaja tidak menghapus data master saat rollback — data master
        // adalah konten operasional (bukan sekadar skema), menghapusnya
        // berisiko menghapus pekerjaan dokter yang sudah dilakukan di atasnya
        // (mis. Perencanaan/Food Recall yang mereferensikan Golongan/Bahan ini).
    }
};
