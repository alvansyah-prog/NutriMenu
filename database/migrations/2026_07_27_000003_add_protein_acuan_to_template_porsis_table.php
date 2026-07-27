<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Revisi 27 Juli 2026: penyusunan menu harus mengikuti kebutuhan protein
     * pasien, bukan cuma total energi (2 pasien kalori sama tapi protein
     * beda harus dapat template berbeda). Tambah kolom acuan protein di
     * Template Porsi supaya pencarian template terdekat (findNearestTemplate
     * di wizard) bisa mempertimbangkan protein juga, bukan hanya kalori.
     */
    public function up(): void
    {
        Schema::table('template_porsis', function (Blueprint $table) {
            $table->decimal('protein_acuan', 5, 1)->nullable()->after('kalori_acuan');
        });
    }

    public function down(): void
    {
        Schema::table('template_porsis', function (Blueprint $table) {
            $table->dropColumn('protein_acuan');
        });
    }
};
