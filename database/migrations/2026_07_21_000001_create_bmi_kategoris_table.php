<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bmi_kategoris', function (Blueprint $table) {
            $table->id();
            $table->decimal('batas_atas', 5, 1)->nullable();
            $table->string('label');
            $table->timestamps();
        });

        DB::table('bmi_kategoris')->insert([
            ['batas_atas' => 18.5, 'label' => 'Kurus (Underweight)', 'created_at' => now(), 'updated_at' => now()],
            ['batas_atas' => 23, 'label' => 'Normal', 'created_at' => now(), 'updated_at' => now()],
            ['batas_atas' => 25, 'label' => 'Berat Badan Lebih (Overweight)', 'created_at' => now(), 'updated_at' => now()],
            ['batas_atas' => 30, 'label' => 'Obesitas I', 'created_at' => now(), 'updated_at' => now()],
            ['batas_atas' => null, 'label' => 'Obesitas II', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bmi_kategoris');
    }
};
