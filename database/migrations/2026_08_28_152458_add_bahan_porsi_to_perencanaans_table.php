<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom TAMBAHAN (bukan ganti `bahan_pilihan`) untuk fitur kombinasi
     * bahan — memungkinkan porsi 1 golongan di 1 slot di-split ke beberapa
     * bahan sekaligus (mis. 0,5 porsi Ayam + 0,5 porsi Ikan), bukan cuma
     * "pilih salah satu, semua dapat porsi penuh" seperti sebelumnya.
     * Struktur: {slot_index: {golongan_id: {bahan_id: porsi}}}.
     * Sengaja terpisah dari `bahan_pilihan` (bukan mengubah strukturnya)
     * supaya SEMUA data perencanaan lama tetap valid & tampil persis sama
     * seperti sebelumnya (mode "pilih salah satu") selama kolom baru ini
     * kosong untuk kombinasi slot+golongan tsb.
     */
    public function up(): void
    {
        Schema::table('perencanaans', function (Blueprint $table) {
            $table->json('bahan_porsi')->nullable()->after('bahan_pilihan');
        });
    }

    public function down(): void
    {
        Schema::table('perencanaans', function (Blueprint $table) {
            $table->dropColumn('bahan_porsi');
        });
    }
};
