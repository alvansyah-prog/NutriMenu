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
        Schema::create('pasien_modifikasi_diet', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained()->cascadeOnDelete();
            $table->foreignId('modifikasi_diet_id')
                ->constrained('modifikasi_diets', 'id', 'pmd_modifikasi_fk')
                ->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['pasien_id', 'modifikasi_diet_id'], 'pasien_modifikasi_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasien_modifikasi_diet');
    }
};
