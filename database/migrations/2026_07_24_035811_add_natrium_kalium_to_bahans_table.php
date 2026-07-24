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
        Schema::table('bahans', function (Blueprint $table) {
            $table->decimal('natrium_mg', 7, 1)->nullable()->after('urt_satuan');
            $table->decimal('kalium_mg', 7, 1)->nullable()->after('natrium_mg');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bahans', function (Blueprint $table) {
            $table->dropColumn(['natrium_mg', 'kalium_mg']);
        });
    }
};
