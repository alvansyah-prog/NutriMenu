<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->boolean('is_protected')->default(false); // true khusus role "Admin" bawaan
            $table->json('permissions'); // {pasien, perencanaan, food-recall, master-data, pengaturan} => bool
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });

        $adminRoleId = DB::table('roles')->insertGetId([
            'nama' => 'Admin',
            'is_protected' => true,
            'urutan' => 1,
            'permissions' => json_encode([
                'pasien' => true,
                'perencanaan' => true,
                'food-recall' => true,
                'master-data' => true,
                'pengaturan' => true,
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $staffRoleId = DB::table('roles')->insertGetId([
            'nama' => 'Staff',
            'is_protected' => false,
            'urutan' => 2,
            'permissions' => json_encode([
                'pasien' => true,
                'perencanaan' => true,
                'food-recall' => true,
                'master-data' => false,
                'pengaturan' => false,
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('username')->constrained('roles');
        });

        DB::table('users')->where('role', 'admin')->update(['role_id' => $adminRoleId]);
        DB::table('users')->where('role', 'staff')->update(['role_id' => $staffRoleId]);

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'staff'])->default('admin')->after('username');
        });

        $adminRoleId = DB::table('roles')->where('nama', 'Admin')->value('id');
        $staffRoleId = DB::table('roles')->where('nama', 'Staff')->value('id');

        DB::table('users')->where('role_id', $adminRoleId)->update(['role' => 'admin']);
        DB::table('users')->where('role_id', $staffRoleId)->update(['role' => 'staff']);

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
        });

        Schema::dropIfExists('roles');
    }
};
