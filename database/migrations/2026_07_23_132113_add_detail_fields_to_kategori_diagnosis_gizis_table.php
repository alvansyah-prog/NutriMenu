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
        Schema::table('kategori_diagnosis_gizis', function (Blueprint $table) {
            $table->string('kelompok')->nullable()->after('nama');
            $table->decimal('energi_kkal_per_kgbb_min', 5, 2)->nullable()->after('basis_bb');
            $table->decimal('energi_kkal_per_kgbb_max', 5, 2)->nullable()->after('energi_kkal_per_kgbb_min');
            $table->decimal('karbo_persen_min', 4, 1)->nullable()->after('lemak_persen_max');
            $table->decimal('karbo_persen_max', 4, 1)->nullable()->after('karbo_persen_min');
            $table->decimal('serat_g_per_hari_min', 5, 1)->nullable()->after('karbo_persen_max');
            $table->decimal('serat_g_per_hari_max', 5, 1)->nullable()->after('serat_g_per_hari_min');
            $table->decimal('cairan_ml_per_kgbb_min', 5, 1)->nullable()->after('serat_g_per_hari_max');
            $table->decimal('cairan_ml_per_kgbb_max', 5, 1)->nullable()->after('cairan_ml_per_kgbb_min');
            $table->string('diet_dasar')->nullable()->after('cairan_ml_per_kgbb_max');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kategori_diagnosis_gizis', function (Blueprint $table) {
            $table->dropColumn([
                'kelompok',
                'energi_kkal_per_kgbb_min', 'energi_kkal_per_kgbb_max',
                'karbo_persen_min', 'karbo_persen_max',
                'serat_g_per_hari_min', 'serat_g_per_hari_max',
                'cairan_ml_per_kgbb_min', 'cairan_ml_per_kgbb_max',
                'diet_dasar',
            ]);
        });
    }
};
