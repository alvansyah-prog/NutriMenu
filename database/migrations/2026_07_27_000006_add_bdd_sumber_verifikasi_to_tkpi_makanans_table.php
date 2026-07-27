<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel resmi TKPI juga punya kolom BDD (Berat Dapat Dimakan, %) dan
     * rujukan sumber pustaka per bahan (mis. "DABM-1964", "KZGM-2001") yang
     * belum tercakup di migration awal. `perlu_verifikasi` menandai baris
     * yang berasal dari transkripsi teks hasil OCR PDF hasil scan (bukan
     * file digital resmi) — default true untuk data impor massal 27 Juli
     * 2026, supaya dokter tahu baris mana yang sebaiknya dicek ulang secara
     * bertahap lewat halaman Master Data > TKPI.
     */
    public function up(): void
    {
        Schema::table('tkpi_makanans', function (Blueprint $table) {
            $table->unsignedTinyInteger('bdd_persen')->nullable()->after('kategori');
            $table->string('sumber_pustaka')->nullable()->after('bdd_persen');
            $table->boolean('perlu_verifikasi')->default(false)->after('aktif');
        });
    }

    public function down(): void
    {
        Schema::table('tkpi_makanans', function (Blueprint $table) {
            $table->dropColumn(['bdd_persen', 'sumber_pustaka', 'perlu_verifikasi']);
        });
    }
};
