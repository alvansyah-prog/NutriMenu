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
        Schema::table('template_porsis', function (Blueprint $table) {
            $table->string('kategori')->nullable()->after('kalori_acuan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('template_porsis', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });
    }
};
