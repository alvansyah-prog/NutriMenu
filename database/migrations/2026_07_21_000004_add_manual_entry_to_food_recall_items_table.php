<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Izinkan item Food Recall dicatat manual (mis. jajanan yang belum ada
     * di daftar bahan) — bahan_id jadi opsional, nilai gizinya diisi langsung
     * alih-alih diturunkan dari golongan.
     */
    public function up(): void
    {
        Schema::table('food_recall_items', function (Blueprint $table) {
            $table->dropForeign(['bahan_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE food_recall_items ALTER COLUMN bahan_id DROP NOT NULL');
        } else {
            DB::statement('ALTER TABLE food_recall_items MODIFY bahan_id BIGINT UNSIGNED NULL');
        }

        Schema::table('food_recall_items', function (Blueprint $table) {
            $table->foreign('bahan_id')->references('id')->on('bahans')->cascadeOnDelete();

            $table->string('nama_manual')->nullable()->after('bahan_id');
            $table->decimal('energi_manual', 6, 1)->nullable()->after('nama_manual');
            $table->decimal('protein_manual', 5, 1)->nullable()->after('energi_manual');
            $table->decimal('lemak_manual', 5, 1)->nullable()->after('protein_manual');
            $table->decimal('karbo_manual', 6, 1)->nullable()->after('lemak_manual');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('food_recall_items', function (Blueprint $table) {
            $table->dropColumn(['nama_manual', 'energi_manual', 'protein_manual', 'lemak_manual', 'karbo_manual']);
            $table->dropForeign(['bahan_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE food_recall_items ALTER COLUMN bahan_id SET NOT NULL');
        } else {
            DB::statement('ALTER TABLE food_recall_items MODIFY bahan_id BIGINT UNSIGNED NOT NULL');
        }

        Schema::table('food_recall_items', function (Blueprint $table) {
            $table->foreign('bahan_id')->references('id')->on('bahans')->cascadeOnDelete();
        });
    }
};
