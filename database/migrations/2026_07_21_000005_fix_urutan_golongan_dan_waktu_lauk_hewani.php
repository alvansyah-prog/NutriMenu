<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * (1) Urutan golongan di lembar cetak/wizard sempat berantakan (Lauk Hewani
     * tampil sebelum Makanan Pokok) — data live sudah pernah diubah lewat fitur
     * reorder Master Data, jadi tidak sinkron lagi dengan urutan seeder.
     * (2) Bahan Lauk Hewani mentah (daging ayam, udang, dst) tampil sebagai
     * "Camilan" di slot Selingan karena waktu_ids-nya kosong (cocok semua waktu)
     * — batasi supaya hanya muncul di waktu makan utama.
     */
    public function up(): void
    {
        $urutan = [
            ['nama' => 'Gol I — Karbohidrat', 'sub' => null, 'urutan' => 1],
            ['nama' => 'Gol II — Lauk Hewani', 'sub' => 'Rendah Lemak', 'urutan' => 2],
            ['nama' => 'Gol II — Lauk Hewani', 'sub' => 'Lemak Sedang', 'urutan' => 3],
            ['nama' => 'Gol II — Lauk Hewani', 'sub' => 'Tinggi Lemak', 'urutan' => 4],
            ['nama' => 'Gol III — Lauk Nabati', 'sub' => null, 'urutan' => 5],
            ['nama' => 'Gol IV — Sayur (B)', 'sub' => null, 'urutan' => 6],
            ['nama' => 'Gol V — Buah', 'sub' => null, 'urutan' => 7],
            ['nama' => 'Gol V — Gula', 'sub' => null, 'urutan' => 8],
            ['nama' => 'Gol VI — Susu', 'sub' => 'Rendah Lemak', 'urutan' => 9],
            ['nama' => 'Gol VI — Susu', 'sub' => 'Lemak Sedang', 'urutan' => 10],
            ['nama' => 'Gol VI — Susu', 'sub' => 'Tinggi Lemak', 'urutan' => 11],
            ['nama' => 'Gol VII — Minyak/Lemak', 'sub' => null, 'urutan' => 12],
            ['nama' => 'Gol VIII — Tanpa Kalori', 'sub' => null, 'urutan' => 13],
        ];

        foreach ($urutan as $row) {
            DB::table('golongans')
                ->where('nama', $row['nama'])
                ->where(function ($q) use ($row) {
                    $row['sub'] === null ? $q->whereNull('sub') : $q->where('sub', $row['sub']);
                })
                ->update(['urutan' => $row['urutan']]);
        }

        $utamaIds = DB::table('waktu_makans')->where('tipe', 'utama')->pluck('id');

        if ($utamaIds->isNotEmpty()) {
            $golonganLaukHewaniIds = DB::table('golongans')->where('nama', 'Gol II — Lauk Hewani')->pluck('id');

            DB::table('bahans')
                ->whereIn('golongan_id', $golonganLaukHewaniIds)
                ->whereNull('waktu_ids')
                ->update(['waktu_ids' => json_encode($utamaIds->values())]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $golonganLaukHewaniIds = DB::table('golongans')->where('nama', 'Gol II — Lauk Hewani')->pluck('id');

        DB::table('bahans')
            ->whereIn('golongan_id', $golonganLaukHewaniIds)
            ->update(['waktu_ids' => null]);
    }
};
