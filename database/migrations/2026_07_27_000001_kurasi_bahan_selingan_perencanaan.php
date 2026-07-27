<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Selingan pada Perencanaan Makan harus jadi daftar terkurasi (susu rendah
     * lemak, yogurt, buah, kacang-kacangan, biskuit, dst — bukan seluruh
     * bahan), sesuai revisi 27 Juli 2026. Bahan mentah/bumbu masak (nasi,
     * kentang, ubi, tempe, tahu, sayur mentah, minyak, santan, gula pasir)
     * masih punya waktu_ids kosong (cocok semua waktu) sehingga ikut muncul
     * sebagai pilihan "Camilan" di slot Selingan — batasi ke waktu makan
     * utama saja, mengikuti pola yang sudah dipakai untuk Lauk Hewani
     * (lihat 2026_07_21_000005_fix_urutan_golongan_dan_waktu_lauk_hewani).
     */
    public function up(): void
    {
        $utamaIds = DB::table('waktu_makans')->where('tipe', 'utama')->pluck('id');

        if ($utamaIds->isEmpty()) {
            return;
        }

        $utamaSaja = [
            ['nama' => 'Gol I — Karbohidrat', 'sub' => null, 'bahan' => ['Nasi putih', 'Bihun', 'Mie', 'Kentang', 'Ubi']],
            ['nama' => 'Gol III — Lauk Nabati', 'sub' => null, 'bahan' => ['Tempe', 'Tahu', 'Kembang tahu']],
            ['nama' => 'Gol IV — Sayur (B)', 'sub' => null, 'bahan' => ['Daun kelor', 'Daun katuk', 'Pokcoy', 'Bayam', 'Sawi', 'Kol', 'Kangkung']],
            ['nama' => 'Gol V — Gula', 'sub' => null, 'bahan' => ['Madu', 'Gula pasir', 'Selai']],
            ['nama' => 'Gol VII — Minyak/Lemak', 'sub' => null, 'bahan' => ['Minyak goreng', 'Mentega', 'Santan', 'Alpukat']],
        ];

        foreach ($utamaSaja as $grup) {
            $golonganId = DB::table('golongans')
                ->where('nama', $grup['nama'])
                ->where(function ($q) use ($grup) {
                    $grup['sub'] === null ? $q->whereNull('sub') : $q->where('sub', $grup['sub']);
                })
                ->value('id');

            if (!$golonganId) {
                continue;
            }

            DB::table('bahans')
                ->where('golongan_id', $golonganId)
                ->whereIn('nama', $grup['bahan'])
                ->whereNull('waktu_ids')
                ->update(['waktu_ids' => json_encode($utamaIds->values())]);
        }

        // Tambah Yogurt sebagai pilihan selingan kurasi (Gol VI — Susu Rendah
        // Lemak), sesuai contoh yang diminta dokter. waktu_ids kosong berarti
        // boleh dipakai di waktu makan mana pun (termasuk selingan).
        $susuRendahLemakId = DB::table('golongans')
            ->where('nama', 'Gol VI — Susu')->where('sub', 'Rendah Lemak')->value('id');

        if ($susuRendahLemakId && !DB::table('bahans')->where('golongan_id', $susuRendahLemakId)->where('nama', 'Yogurt rendah lemak')->exists()) {
            $urutan = DB::table('bahans')->where('golongan_id', $susuRendahLemakId)->max('urutan');

            DB::table('bahans')->insert([
                'golongan_id' => $susuRendahLemakId,
                'nama' => 'Yogurt rendah lemak',
                'gram' => 200,
                'urt_jumlah' => 1,
                'urt_satuan' => 'gelas',
                'waktu_ids' => null,
                'urutan' => ($urutan ?? 0) + 1,
                'aktif' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $golonganNamaSub = [
            ['Gol I — Karbohidrat', null],
            ['Gol III — Lauk Nabati', null],
            ['Gol IV — Sayur (B)', null],
            ['Gol V — Gula', null],
            ['Gol VII — Minyak/Lemak', null],
        ];

        foreach ($golonganNamaSub as [$nama, $sub]) {
            $golonganId = DB::table('golongans')->where('nama', $nama)
                ->where(function ($q) use ($sub) {
                    $sub === null ? $q->whereNull('sub') : $q->where('sub', $sub);
                })->value('id');

            if ($golonganId) {
                DB::table('bahans')->where('golongan_id', $golonganId)->update(['waktu_ids' => null]);
            }
        }

        $susuRendahLemakId = DB::table('golongans')
            ->where('nama', 'Gol VI — Susu')->where('sub', 'Rendah Lemak')->value('id');

        if ($susuRendahLemakId) {
            DB::table('bahans')->where('golongan_id', $susuRendahLemakId)->where('nama', 'Yogurt rendah lemak')->delete();
        }
    }
};
