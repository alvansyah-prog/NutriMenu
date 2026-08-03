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
        Schema::table('perencanaans', function (Blueprint $table) {
            $table->string('energi_metode')->nullable()->after('energi_sumber');
            $table->float('protein_manual_g_per_kgbb')->nullable()->after('protein_sumber');
            $table->string('protein_manual_bb_basis')->nullable()->after('protein_manual_g_per_kgbb');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('perencanaans', function (Blueprint $table) {
            $table->dropColumn(['energi_metode', 'protein_manual_g_per_kgbb', 'protein_manual_bb_basis']);
        });
    }
};
