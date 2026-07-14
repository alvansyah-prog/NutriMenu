<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('waktu_makans', function (Blueprint $table) {
            $table->enum('tipe', ['utama', 'selingan'])->default('utama')->after('jam');
        });
    }

    public function down(): void
    {
        Schema::table('waktu_makans', function (Blueprint $table) {
            $table->dropColumn('tipe');
        });
    }
};
