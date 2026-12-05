<?php

use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SeederMigrasi;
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
        // Data dasar langsung diisi (migration snapshot bahan sesudah ini
        // butuh golongan sudah ada). Seeder acuan bisa memakai kolom dari
        // migration yang lebih baru — kalau skemanya belum siap, ditunda ke
        // migration terakhir (lihat SeederMigrasi).
        (new DatabaseSeeder())->jalankanDasar();

        foreach (DatabaseSeeder::SEEDER_ACUAN as $seeder) {
            SeederMigrasi::jalankan($seeder);
        }
    }

    public function down(): void
    {
        // Sengaja tidak menghapus data master saat rollback — data master
        // adalah konten operasional (bukan sekadar skema), menghapusnya
        // berisiko menghapus pekerjaan dokter yang sudah dilakukan di atasnya
        // (mis. Perencanaan/Food Recall yang mereferensikan Golongan/Bahan ini).
    }
};
