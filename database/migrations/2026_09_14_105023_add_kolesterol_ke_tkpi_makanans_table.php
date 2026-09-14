<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tkpi_makanans', function (Blueprint $table) {
            $table->decimal('kolesterol_mg', 8, 2)->nullable()->after('kalium_mg');
        });
    }

    public function down(): void
    {
        Schema::table('tkpi_makanans', function (Blueprint $table) {
            $table->dropColumn('kolesterol_mg');
        });
    }
};
