<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pasiens', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->unsignedSmallInteger('usia');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->decimal('bb', 5, 1)->nullable();
            $table->decimal('tb', 5, 1)->nullable();
            $table->string('diagnosis')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('golongans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');                    // mis. "Gol I — Karbohidrat"
            $table->string('sub')->nullable();         // mis. "Rendah Lemak"
            $table->string('label_output');            // label di lembar saran makan, mis. "Makanan pokok"
            $table->decimal('energi', 6, 1)->default(0);   // kkal per 1 porsi penukar
            $table->decimal('protein', 5, 1)->default(0);
            $table->decimal('lemak', 5, 1)->default(0);
            $table->decimal('karbo', 5, 1)->default(0);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('bahans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('golongan_id')->constrained('golongans')->cascadeOnDelete();
            $table->string('nama');
            $table->decimal('gram', 6, 1)->nullable();      // gram per 1 porsi penukar
            $table->decimal('urt_jumlah', 6, 2)->nullable(); // angka URT (bisa di-scale per porsi)
            $table->string('urt_satuan')->nullable();        // mis. "sendok makan", "potong sedang"
            $table->json('waktu_ids')->nullable();           // null = cocok semua waktu makan
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('waktu_makans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');                     // mis. "Makan Pagi"
            $table->string('jam')->nullable();          // mis. "07.00 - 08.00"
            $table->decimal('persen_default', 5, 2)->default(0);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('standar_kaloris', function (Blueprint $table) {
            $table->id();
            $table->string('nama');                     // mis. "AKG 2019 — Perempuan 19-29 th"
            $table->unsignedSmallInteger('kalori');
            $table->decimal('protein', 5, 1)->default(0);
            $table->decimal('lemak', 5, 1)->default(0);
            $table->decimal('karbo', 5, 1)->default(0);
            $table->string('keterangan')->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('edukasis', function (Blueprint $table) {
            $table->id();
            $table->string('kelompok');                 // mis. "Umum", "Diabetes Melitus"
            $table->text('teks');
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('ide_masakans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('waktu_makan_id')->nullable()->constrained('waktu_makans')->nullOnDelete();
            $table->text('teks');
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('lokasi_praktiks', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('alamat')->nullable();
            $table->string('jadwal')->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('pengaturans', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('perencanaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            $table->date('tanggal');
            $table->unsignedSmallInteger('kalori');
            $table->decimal('protein', 5, 1)->default(0);
            $table->decimal('lemak', 5, 1)->default(0);
            $table->decimal('karbo', 6, 1)->default(0);
            $table->string('cairan')->nullable();       // mis. "1,5-2 liter/hari"
            $table->json('slots');                      // [{waktu_makan_id, nama, jam, persen}]
            $table->json('porsi');                      // {golongan_id: {slot_index: porsi}}
            $table->json('edukasi_ids')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perencanaans');
        Schema::dropIfExists('pengaturans');
        Schema::dropIfExists('lokasi_praktiks');
        Schema::dropIfExists('ide_masakans');
        Schema::dropIfExists('edukasis');
        Schema::dropIfExists('standar_kaloris');
        Schema::dropIfExists('waktu_makans');
        Schema::dropIfExists('bahans');
        Schema::dropIfExists('golongans');
        Schema::dropIfExists('pasiens');
    }
};
