<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_porsis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');                                 // mis. "Template 1500 kkal"
            $table->unsignedSmallInteger('kalori_acuan')->nullable();
            $table->json('porsi_per_golongan');                     // {golongan_id: jumlah_porsi}
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_porsis');
    }
};
