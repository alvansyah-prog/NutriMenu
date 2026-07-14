<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('food_recalls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            $table->date('tanggal');
            $table->unsignedSmallInteger('kalori_target')->nullable();
            $table->decimal('protein_target', 5, 1)->nullable();
            $table->decimal('lemak_target', 5, 1)->nullable();
            $table->decimal('karbo_target', 6, 1)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('food_recall_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_recall_id')->constrained('food_recalls')->cascadeOnDelete();
            $table->foreignId('bahan_id')->constrained('bahans')->cascadeOnDelete();
            $table->foreignId('waktu_makan_id')->nullable()->constrained('waktu_makans')->nullOnDelete();
            $table->decimal('gram_dimakan', 6, 1);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('food_recall_items');
        Schema::dropIfExists('food_recalls');
    }
};
