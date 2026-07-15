<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('session_switch_requests', function (Blueprint $table) {
            // Menandai sesi mana yang "menang" (baru login) supaya sesi itu tidak ikut
            // di-logout oleh polling-nya sendiri saat mengecek status approved yang sama.
            $table->string('winner_session_id')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('session_switch_requests', function (Blueprint $table) {
            $table->dropColumn('winner_session_id');
        });
    }
};
