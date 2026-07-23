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
        Schema::create('kategori_diagnosis_gizis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('basis_bb', ['aktual', 'ideal', 'adjusted'])->default('aktual');
            $table->decimal('protein_min', 4, 2)->nullable();
            $table->decimal('protein_max', 4, 2)->nullable();
            $table->decimal('lemak_persen_min', 4, 1)->nullable();
            $table->decimal('lemak_persen_max', 4, 1)->nullable();
            $table->text('catatan')->nullable();
            $table->smallInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategori_diagnosis_gizis');
    }
};
