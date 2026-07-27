<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Lanjutan dari 2026_07_27_000001_kurasi_bahan_selingan_perencanaan.
     *
     * Saat memeriksa data LIVE (bukan cuma seeder awal), ternyata banyak
     * bahan yang ditambahkan belakangan (lewat Master Data) masih punya
     * waktu_ids kosong — artinya ikut muncul sebagai pilihan "Selingan" di
     * Perencanaan Makan padahal jelas bukan camilan (nasi, mi, tepung,
     * sayur mentah, daging mentah, minyak masak, dst). Migration ini
     * membatasi bahan-bahan tsb ke waktu makan UTAMA saja, berdasarkan ID
     * bahan yang sudah diverifikasi satu per satu (bukan tebakan nama),
     * supaya tidak salah membatasi bahan yang justru layak jadi selingan
     * (mis. kacang-kacangan tetap dibiarkan bebas).
     */
    public function up(): void
    {
        $utamaIds = DB::table('waktu_makans')->where('tipe', 'utama')->pluck('id');

        if ($utamaIds->isEmpty()) {
            return;
        }

        $utamaJson = json_encode($utamaIds->values());

        // Gol II — Lauk Hewani (semua sub-golongan): daging/ikan/telur mentah
        // yang ditambahkan setelah migration 2026_07_21_000005, belum ikut
        // terbatasi ke waktu makan utama.
        $golonganLaukHewaniIds = DB::table('golongans')->where('nama', 'Gol II — Lauk Hewani')->pluck('id');
        DB::table('bahans')
            ->whereIn('golongan_id', $golonganLaukHewaniIds)
            ->whereNull('waktu_ids')
            ->update(['waktu_ids' => $utamaJson]);

        // Gol I — Karbohidrat: bahan pokok baru (nasi, mi, tepung, dst), KECUALI
        // Crackers yang tetap diperlakukan sebagai camilan (sejajar Biskuit/Oatmeal).
        $idBahanUtamaSaja = [
            45, 46, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, // Gol I (kecuali 47=Crackers)
            88, 87, 89, // Gol III: Tempe kedelai, Oncom, Pete segar
            90, 91, 92, 93, 94, 95, 96, 97, 98, 99, 100, 101, 102, 103, 104, 105,
            106, 107, 108, 109, 110, 111, 112, 113, 114, 115, 116, 117, 118, 119, 120, // Gol IV — Sayur (semua)
            142, // Gol V — Gula: Gula
            154, 155, 156, 157, 158, 160, 161, 162, // Gol VII — minyak/lemak masak (bukan Alpukat/Kacang almond/Kelapa/Keju krim)
        ];

        DB::table('bahans')
            ->whereIn('id', $idBahanUtamaSaja)
            ->whereNull('waktu_ids')
            ->update(['waktu_ids' => $utamaJson]);
    }

    public function down(): void
    {
        $golonganLaukHewaniIds = DB::table('golongans')->where('nama', 'Gol II — Lauk Hewani')->pluck('id');
        DB::table('bahans')->whereIn('golongan_id', $golonganLaukHewaniIds)->update(['waktu_ids' => null]);

        $idBahanUtamaSaja = [
            45, 46, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60,
            88, 87, 89,
            90, 91, 92, 93, 94, 95, 96, 97, 98, 99, 100, 101, 102, 103, 104, 105,
            106, 107, 108, 109, 110, 111, 112, 113, 114, 115, 116, 117, 118, 119, 120,
            142,
            154, 155, 156, 157, 158, 160, 161, 162,
        ];
        DB::table('bahans')->whereIn('id', $idBahanUtamaSaja)->update(['waktu_ids' => null]);
    }
};
