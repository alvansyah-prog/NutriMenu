<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Revisi 27 Juli 2026: TKPI (Tabel Komposisi Pangan Indonesia, Kemenkes
     * 2020) jadi sumber utama perhitungan kandungan gizi OTOMATIS — bukan
     * cuma kalori/protein/lemak/karbo seperti DKBM (golongans/bahans, yang
     * TETAP dipakai sebagai database penukar), tapi juga vitamin/mineral.
     * Semua kolom nutrisi nullable KECUALI kode/nama, karena tidak semua
     * bahan di tabel resmi punya seluruh nilai (hasil analisis lab/estimasi/
     * pinjaman literatur berbeda-beda kelengkapannya per bahan).
     *
     * Tabel ini sengaja dibuat KOSONG — data diisi lewat `php artisan
     * tkpi:import` dari file digital resmi begitu tersedia (lihat
     * app/Console/Commands/ImportTkpi.php), bukan diketik ulang manual dari
     * hasil scan PDF yang berisiko salah untuk data kesehatan.
     */
    public function up(): void
    {
        Schema::create('tkpi_makanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('kategori')->nullable();

            // Nilai gizi per 100 gram bahan mentah/siap santap sesuai TKPI.
            $table->decimal('air_g', 6, 2)->nullable();
            $table->decimal('energi_kkal', 7, 1)->nullable();
            $table->decimal('protein_g', 6, 2)->nullable();
            $table->decimal('lemak_g', 6, 2)->nullable();
            $table->decimal('karbohidrat_g', 6, 2)->nullable();
            $table->decimal('serat_g', 6, 2)->nullable();
            $table->decimal('abu_g', 6, 2)->nullable();
            $table->decimal('kalsium_mg', 8, 2)->nullable();
            $table->decimal('fosfor_mg', 8, 2)->nullable();
            $table->decimal('besi_mg', 8, 2)->nullable();
            $table->decimal('natrium_mg', 8, 2)->nullable();
            $table->decimal('kalium_mg', 8, 2)->nullable();
            $table->decimal('tembaga_mg', 8, 3)->nullable();
            $table->decimal('seng_mg', 8, 2)->nullable();
            $table->decimal('retinol_mcg', 8, 2)->nullable();
            $table->decimal('betakaroten_mcg', 8, 2)->nullable();
            $table->decimal('karotentotal_mcg', 8, 2)->nullable();
            $table->decimal('tiamin_mg', 6, 3)->nullable();
            $table->decimal('riboflavin_mg', 6, 3)->nullable();
            $table->decimal('niasin_mg', 6, 2)->nullable();
            $table->decimal('vitamin_c_mg', 6, 2)->nullable();

            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tkpi_makanans');
    }
};
