<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $buahGula = DB::table('golongans')->where('nama', 'Gol V — Buah & Gula')->first();

        if (!$buahGula) {
            return;
        }

        DB::table('golongans')->where('id', $buahGula->id)->update(['nama' => 'Gol V — Buah']);

        DB::table('golongans')->where('urutan', '>', $buahGula->urutan)->increment('urutan');

        $gulaId = DB::table('golongans')->insertGetId([
            'nama' => 'Gol V — Gula',
            'sub' => null,
            'label_output' => 'Gula',
            'energi' => 50,
            'protein' => 0,
            'lemak' => 0,
            'karbo' => 12,
            'urutan' => $buahGula->urutan + 1,
            'aktif' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('bahans')
            ->where('golongan_id', $buahGula->id)
            ->whereIn('nama', ['Madu', 'Gula pasir', 'Selai'])
            ->update(['golongan_id' => $gulaId]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $buah = DB::table('golongans')->where('nama', 'Gol V — Buah')->first();
        $gula = DB::table('golongans')->where('nama', 'Gol V — Gula')->first();

        if (!$buah || !$gula) {
            return;
        }

        DB::table('bahans')->where('golongan_id', $gula->id)->update(['golongan_id' => $buah->id]);
        DB::table('golongans')->where('id', $gula->id)->delete();
        DB::table('golongans')->where('urutan', '>', $buah->urutan)->decrement('urutan');
        DB::table('golongans')->where('id', $buah->id)->update(['nama' => 'Gol V — Buah & Gula']);
    }
};
