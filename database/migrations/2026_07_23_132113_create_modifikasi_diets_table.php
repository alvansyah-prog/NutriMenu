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
        Schema::create('modifikasi_diets', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('makanan_pokok')->nullable();
            $table->text('protein_hewani')->nullable();
            $table->text('protein_nabati')->nullable();
            $table->text('sayuran')->nullable();
            $table->text('buah')->nullable();
            $table->text('lemak')->nullable();
            $table->text('keterangan')->nullable();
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
        Schema::dropIfExists('modifikasi_diets');
    }
};
