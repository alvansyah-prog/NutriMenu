<?php

use Database\Seeders\SeederMigrasi;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Menjalankan seeder yang ditunda oleh migration-migration seeding
     * sebelumnya karena skemanya belum lengkap saat itu (hanya terjadi di
     * instalasi baru / database kosong, mis. Supabase). HARUS tetap menjadi
     * migration terakhir yang menyentuh data seeder. Di database yang sudah
     * berjalan tidak ada yang tertunda, jadi migration ini tidak mengubah apa-apa.
     */
    public function up(): void
    {
        SeederMigrasi::jalankanTertunda();
    }

    public function down(): void
    {
        //
    }
};
