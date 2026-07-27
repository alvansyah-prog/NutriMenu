<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Revisi 27 Juli 2026:
     * (1) Item Food Recall bisa merujuk ke TKPI (selain bahan DKBM/manual
     *     yang sudah ada) — sejajar dengan bahan_id/nama_manual, supaya begitu
     *     data TKPI diimpor, dokter bisa mencatat asupan pasien dari database
     *     gizi lengkap tanpa dibatasi daftar bahan DKBM.
     * (2) food_recalls ditautkan ke Perencanaan (perencanaan_id) supaya target
     *     yang dibandingkan adalah target Perencanaan yang SAH milik pasien
     *     tsb, bukan angka hasil copy-paste manual yang bisa nyasar/basi.
     */
    public function up(): void
    {
        Schema::table('food_recall_items', function (Blueprint $table) {
            $table->foreignId('tkpi_makanan_id')->nullable()->after('bahan_id')
                ->constrained('tkpi_makanans')->nullOnDelete();
        });

        Schema::table('food_recalls', function (Blueprint $table) {
            $table->foreignId('perencanaan_id')->nullable()->after('pasien_id')
                ->constrained('perencanaans')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('food_recall_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tkpi_makanan_id');
        });

        Schema::table('food_recalls', function (Blueprint $table) {
            $table->dropConstrainedForeignId('perencanaan_id');
        });
    }
};
