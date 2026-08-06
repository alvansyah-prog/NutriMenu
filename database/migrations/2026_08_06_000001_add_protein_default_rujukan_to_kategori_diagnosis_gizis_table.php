<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Revisi 6 Agustus 2026: tabel makronutrien "final" dari dokter memuat
     * nilai Protein default yang beda dari sekadar titik tengah (min+max)/2
     * (mis. Kanker: min>1.0, default 1.2, max 1.5) — perlu kolom sendiri.
     * `rujukan` menampung sitasi literatur (ESPEN/ASPEN/KDIGO/dst) per baris,
     * pola sama seperti `tkpi_makanans.sumber_pustaka`.
     */
    public function up(): void
    {
        Schema::table('kategori_diagnosis_gizis', function (Blueprint $table) {
            $table->decimal('protein_default', 4, 2)->nullable()->after('protein_min');
            $table->string('rujukan')->nullable()->after('diet_dasar');
        });
    }

    public function down(): void
    {
        Schema::table('kategori_diagnosis_gizis', function (Blueprint $table) {
            $table->dropColumn(['protein_default', 'rujukan']);
        });
    }
};
