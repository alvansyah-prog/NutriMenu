<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pasien_kategori_diagnosis_gizi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kategori_diagnosis_gizi_id')
                ->constrained('kategori_diagnosis_gizis', 'id', 'pkdg_kategori_fk')
                ->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['pasien_id', 'kategori_diagnosis_gizi_id'], 'pasien_kategori_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasien_kategori_diagnosis_gizi');
    }
};
