<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menandai Bahan yang dibuat otomatis dari pencarian TKPI di halaman
     * Perencanaan ("cari bahan lain") — supaya kalau bahan yang sama dicari
     * lagi untuk golongan yang sama, sistem re-pakai baris yang sudah ada
     * (bukan bikin duplikat), dan supaya ke depannya kelihatan mana bahan
     * yang asalnya dari TKPI vs yang dikurasi manual.
     */
    public function up(): void
    {
        Schema::table('bahans', function (Blueprint $table) {
            $table->foreignId('tkpi_makanan_id')->nullable()->after('golongan_id')->constrained('tkpi_makanans')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('bahans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tkpi_makanan_id');
        });
    }
};
