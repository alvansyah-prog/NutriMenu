<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * URT (Ukuran Rumah Tangga) opsional untuk data TKPI — dipakai di Food
     * Recall supaya pencatatan asupan pasien bisa lewat URT (mis. "1 centong
     * nasi") dengan gram dihitung otomatis, bukan cuma input gram langsung.
     * Beda dari `bahans.urt_jumlah`+`gram` (yang menyatakan "sekian URT =
     * sekian gram PER 1 PORSI penukar") — TKPI tidak punya konsep porsi,
     * jadi `urt_gram` di sini langsung berarti "berapa gram utk 1 satuan
     * urt_satuan" (mis. urt_satuan="centong", urt_gram=100).
     */
    public function up(): void
    {
        Schema::table('tkpi_makanans', function (Blueprint $table) {
            $table->string('urt_satuan')->nullable()->after('bdd_persen');
            $table->decimal('urt_gram', 8, 2)->nullable()->after('urt_satuan');
        });
    }

    public function down(): void
    {
        Schema::table('tkpi_makanans', function (Blueprint $table) {
            $table->dropColumn(['urt_satuan', 'urt_gram']);
        });
    }
};
