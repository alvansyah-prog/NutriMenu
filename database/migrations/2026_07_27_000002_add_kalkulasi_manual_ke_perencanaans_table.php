<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Revisi 27 Juli 2026: dokter perlu opsi kalkulasi manual (berat badan
     * acuan, energi kkal/kgBB, protein) sebagai alternatif hasil otomatis,
     * dan sistem harus tetap menyimpan kedua metode + kolom mana yang
     * dipakai, bukan menimpa diam-diam. Juga menyimpan prioritas
     * lemak/karbohidrat (mana yang jadi acuan langsung, mana yang jadi
     * sisa energi).
     */
    public function up(): void
    {
        Schema::table('perencanaans', function (Blueprint $table) {
            $table->decimal('bb_acuan_manual', 5, 1)->nullable()->after('karbo');
            $table->enum('bb_acuan_sumber', ['otomatis', 'manual'])->default('otomatis')->after('bb_acuan_manual');
            $table->decimal('energi_manual_kkal_per_kgbb', 5, 1)->nullable()->after('bb_acuan_sumber');
            $table->enum('energi_sumber', ['otomatis', 'manual'])->default('otomatis')->after('energi_manual_kkal_per_kgbb');
            $table->enum('protein_sumber', ['otomatis', 'manual'])->default('otomatis')->after('energi_sumber');
            $table->enum('macro_priority', ['lemak', 'karbo'])->default('lemak')->after('protein_sumber');
        });
    }

    public function down(): void
    {
        Schema::table('perencanaans', function (Blueprint $table) {
            $table->dropColumn([
                'bb_acuan_manual',
                'bb_acuan_sumber',
                'energi_manual_kkal_per_kgbb',
                'energi_sumber',
                'protein_sumber',
                'macro_priority',
            ]);
        });
    }
};
