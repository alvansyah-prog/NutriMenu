<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Override teks manual per baris kategori di halaman cetak — dokter bisa
     * mengetik ulang langsung baris "Singkong (60 g/¾ potong)/..." tanpa
     * lewat form checklist bahan. Struktur: {slot_index: {golongan_id atau
     * "camilan": "teks manual"}}. Kalau kombinasi slot+key tidak ada di sini,
     * teks tetap dihitung otomatis dari bahan_pilihan seperti sebelumnya —
     * kolom ini murni tambahan opsional, tidak mengubah perilaku lama.
     */
    public function up(): void
    {
        Schema::table('perencanaans', function (Blueprint $table) {
            $table->json('teks_override')->nullable()->after('bahan_porsi');
        });
    }

    public function down(): void
    {
        Schema::table('perencanaans', function (Blueprint $table) {
            $table->dropColumn('teks_override');
        });
    }
};
