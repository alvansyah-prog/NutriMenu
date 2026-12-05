<?php

use Database\Seeders\IdSnapshot;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Snapshot lengkap tabel `bahans` per 27 Juli 2026 — mencakup seluruh
     * bahan yang sudah ditambahkan manual lewat Master Data (di luar seeder
     * awal BahanMakananDbmpSeeder/DatabaseSeeder), plus semua perbaikan
     * waktu_ids dari migration-migration sebelumnya hari ini. Ini menjadi
     * acuan supaya instalasi baru langsung punya data bahan yang sama
     * lengkapnya dengan yang berjalan sekarang, cukup lewat `php artisan
     * migrate` tanpa langkah tambahan.
     *
     * updateOrInsert dikunci ke (golongan_id, nama) — aman dijalankan ulang,
     * baris yang sudah ada hanya diperbarui, tidak diduplikasi.
     */
    public function up(): void
    {
        $rows = [
            ['golongan_id' => 1, 'nama' => 'Nasi putih', 'gram' => 100, 'urt_jumlah' => 6, 'urt_satuan' => 'sendok makan', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 1, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Bihun', 'gram' => 50, 'urt_jumlah' => 0.5, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 2, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Mie', 'gram' => 50, 'urt_jumlah' => 0.5, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 3, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Kentang', 'gram' => 210, 'urt_jumlah' => 2, 'urt_satuan' => 'buah sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 4, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Ubi', 'gram' => 135, 'urt_jumlah' => 1, 'urt_satuan' => 'biji sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 5, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Roti gandum', 'gram' => 70, 'urt_jumlah' => 2, 'urt_satuan' => 'iris', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 6, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Biskuit', 'gram' => 40, 'urt_jumlah' => 2, 'urt_satuan' => 'buah besar', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 7, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Oatmeal', 'gram' => 45, 'urt_jumlah' => 2, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 8, 'aktif' => true],
            ['golongan_id' => 2, 'nama' => 'Daging ayam tanpa kulit', 'gram' => 40, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 9, 'aktif' => true],
            ['golongan_id' => 2, 'nama' => 'Udang segar', 'gram' => 35, 'urt_jumlah' => 5, 'urt_satuan' => 'ekor sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 23,
  1 => 24,
)), 'urutan' => 10, 'aktif' => true],
            ['golongan_id' => 2, 'nama' => 'Ikan segar', 'gram' => 40, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 11, 'aktif' => true],
            ['golongan_id' => 2, 'nama' => 'Teri nasi', 'gram' => 20, 'urt_jumlah' => 0.33, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 12, 'aktif' => true],
            ['golongan_id' => 3, 'nama' => 'Hati ayam', 'gram' => 30, 'urt_jumlah' => 1, 'urt_satuan' => 'buah sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 23,
  1 => 24,
)), 'urutan' => 13, 'aktif' => true],
            ['golongan_id' => 3, 'nama' => 'Hati sapi', 'gram' => 35, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 23,
  1 => 24,
)), 'urutan' => 14, 'aktif' => true],
            ['golongan_id' => 3, 'nama' => 'Daging sapi', 'gram' => 35, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 15, 'aktif' => true],
            ['golongan_id' => 3, 'nama' => 'Telur ayam', 'gram' => 55, 'urt_jumlah' => 1, 'urt_satuan' => 'butir', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 16, 'aktif' => true],
            ['golongan_id' => 5, 'nama' => 'Tempe', 'gram' => 50, 'urt_jumlah' => 2, 'urt_satuan' => 'potong sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 17, 'aktif' => true],
            ['golongan_id' => 5, 'nama' => 'Tahu', 'gram' => 110, 'urt_jumlah' => 1, 'urt_satuan' => 'biji besar', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 18, 'aktif' => true],
            ['golongan_id' => 5, 'nama' => 'Kacang hijau', 'gram' => 20, 'urt_jumlah' => 2, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 19, 'aktif' => true],
            ['golongan_id' => 5, 'nama' => 'Kacang merah', 'gram' => 20, 'urt_jumlah' => 2, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 20, 'aktif' => true],
            ['golongan_id' => 5, 'nama' => 'Kembang tahu', 'gram' => 20, 'urt_jumlah' => 1, 'urt_satuan' => 'lembar', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 21, 'aktif' => true],
            ['golongan_id' => 5, 'nama' => 'Kacang mete', 'gram' => 15, 'urt_jumlah' => 1.5, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 22, 'aktif' => true],
            ['golongan_id' => 5, 'nama' => 'Kacang almond', 'gram' => 15, 'urt_jumlah' => 7, 'urt_satuan' => 'biji', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 23, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Daun kelor', 'gram' => 100, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 24, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Daun katuk', 'gram' => 100, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 25, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Pokcoy', 'gram' => 100, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 26, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Bayam', 'gram' => 100, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 27, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Sawi', 'gram' => 100, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 28, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Kol', 'gram' => 100, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 29, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Kangkung', 'gram' => 100, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 30, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Jeruk manis', 'gram' => 110, 'urt_jumlah' => 1, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 31, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Jambu biji', 'gram' => 100, 'urt_jumlah' => 0.5, 'urt_satuan' => 'buah besar', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 32, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Semangka', 'gram' => 180, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 33, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Strawberry', 'gram' => 215, 'urt_jumlah' => 2, 'urt_satuan' => 'buah besar', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 34, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Apel', 'gram' => 85, 'urt_jumlah' => 0.5, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 35, 'aktif' => true],
            ['golongan_id' => 13, 'nama' => 'Madu', 'gram' => 15, 'urt_jumlah' => 0.5, 'urt_satuan' => 'sendok makan', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 36, 'aktif' => true],
            ['golongan_id' => 13, 'nama' => 'Gula pasir', 'gram' => 13, 'urt_jumlah' => 1, 'urt_satuan' => 'sendok makan', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 37, 'aktif' => true],
            ['golongan_id' => 13, 'nama' => 'Selai', 'gram' => 15, 'urt_jumlah' => 0.5, 'urt_satuan' => 'sendok makan', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 38, 'aktif' => true],
            ['golongan_id' => 9, 'nama' => 'Susu sapi', 'gram' => 200, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 39, 'aktif' => true],
            ['golongan_id' => 8, 'nama' => 'Susu skim', 'gram' => 200, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 40, 'aktif' => true],
            ['golongan_id' => 11, 'nama' => 'Minyak goreng', 'gram' => 5, 'urt_jumlah' => 1, 'urt_satuan' => 'sendok teh', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 41, 'aktif' => true],
            ['golongan_id' => 11, 'nama' => 'Mentega', 'gram' => 15, 'urt_jumlah' => 1, 'urt_satuan' => 'sendok makan', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 22,
  1 => 23,
)), 'urutan' => 42, 'aktif' => true],
            ['golongan_id' => 11, 'nama' => 'Santan', 'gram' => 40, 'urt_jumlah' => 0.33, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 22,
  1 => 23,
)), 'urutan' => 43, 'aktif' => true],
            ['golongan_id' => 11, 'nama' => 'Alpukat', 'gram' => 60, 'urt_jumlah' => 0.5, 'urt_satuan' => 'buah besar', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 44, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Beras', 'gram' => 50, 'urt_jumlah' => 0.5, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Bubur beras', 'gram' => 400, 'urt_jumlah' => 2, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Crackers', 'gram' => 50, 'urt_jumlah' => 5, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Jagung segar', 'gram' => 120, 'urt_jumlah' => 0.5, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Makaroni', 'gram' => 50, 'urt_jumlah' => 0.5, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Mi basah', 'gram' => 200, 'urt_jumlah' => 2, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Mi kering', 'gram' => 50, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Nasi', 'gram' => 100, 'urt_jumlah' => 0.75, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Nasi tim', 'gram' => 200, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Roti putih', 'gram' => 70, 'urt_jumlah' => 3, 'urt_satuan' => 'iris', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Singkong', 'gram' => 120, 'urt_jumlah' => 1.5, 'urt_satuan' => 'potong', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Talas', 'gram' => 125, 'urt_jumlah' => 0.5, 'urt_satuan' => 'buah sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Tape singkong', 'gram' => 100, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Tepung beras', 'gram' => 50, 'urt_jumlah' => 8, 'urt_satuan' => 'sendok makan', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Tepung terigu', 'gram' => 50, 'urt_jumlah' => 5, 'urt_satuan' => 'sendok makan', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 1, 'nama' => 'Tepung hunkwee', 'gram' => 50, 'urt_jumlah' => 10, 'urt_satuan' => 'sendok makan', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 2, 'nama' => 'Ayam tanpa kulit', 'gram' => 40, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 2, 'nama' => 'Babat', 'gram' => 40, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 2, 'nama' => 'Daging kerbau', 'gram' => 35, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 2, 'nama' => 'Ikan asin', 'gram' => 15, 'urt_jumlah' => 1, 'urt_satuan' => 'potong kecil', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 21,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 2, 'nama' => 'Ikan teri', 'gram' => 15, 'urt_jumlah' => 1, 'urt_satuan' => 'sendok makan', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 2, 'nama' => 'Kepiting', 'gram' => 50, 'urt_jumlah' => 0.33, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 24,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 2, 'nama' => 'Kerang', 'gram' => 90, 'urt_jumlah' => 0.5, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 23,
  1 => 24,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 2, 'nama' => 'Cumi-cumi', 'gram' => 45, 'urt_jumlah' => 1, 'urt_satuan' => 'ekor sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 23,
  1 => 24,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 2, 'nama' => 'Putih telur ayam', 'gram' => 65, 'urt_jumlah' => 1.5, 'urt_satuan' => 'butir', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 3, 'nama' => 'Bakso', 'gram' => 170, 'urt_jumlah' => 10, 'urt_satuan' => 'buah sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 24,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 3, 'nama' => 'Daging kambing', 'gram' => 40, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 3, 'nama' => 'Otak', 'gram' => 60, 'urt_jumlah' => 1, 'urt_satuan' => 'potong besar', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 22,
  1 => 23,
  2 => 24,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 3, 'nama' => 'Telur bebek', 'gram' => 50, 'urt_jumlah' => 1, 'urt_satuan' => 'butir', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 3, 'nama' => 'Usus sapi', 'gram' => 50, 'urt_jumlah' => 1, 'urt_satuan' => 'potong besar', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 24,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 4, 'nama' => 'Ayam dengan kulit', 'gram' => 35, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 22,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 4, 'nama' => 'Bebek', 'gram' => 45, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 22,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 4, 'nama' => 'Corned beef', 'gram' => 45, 'urt_jumlah' => 3, 'urt_satuan' => 'sendok makan', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 21,
  1 => 22,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 4, 'nama' => 'Daging babi', 'gram' => 50, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 22,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 4, 'nama' => 'Kuning telur ayam', 'gram' => 45, 'urt_jumlah' => 4, 'urt_satuan' => 'butir', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 22,
  1 => 23,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 4, 'nama' => 'Sosis', 'gram' => 50, 'urt_jumlah' => 1, 'urt_satuan' => 'potong kecil', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 21,
  1 => 22,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 4, 'nama' => 'Ham', 'gram' => 40, 'urt_jumlah' => 1.5, 'urt_satuan' => 'potong kecil', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 21,
  1 => 22,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 4, 'nama' => 'Sarden', 'gram' => 35, 'urt_jumlah' => 0.5, 'urt_satuan' => 'potong sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 21,
  1 => 22,
  2 => 24,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 5, 'nama' => 'Kacang kedelai', 'gram' => 25, 'urt_jumlah' => 2.5, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 5, 'nama' => 'Kacang tanah', 'gram' => 15, 'urt_jumlah' => 2, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 5, 'nama' => 'Kacang tolo', 'gram' => 20, 'urt_jumlah' => 2, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 5, 'nama' => 'Keju kacang tanah', 'gram' => 15, 'urt_jumlah' => 2, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 5, 'nama' => 'Oncom', 'gram' => 40, 'urt_jumlah' => 2, 'urt_satuan' => 'potong kecil', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 5, 'nama' => 'Tempe kedelai', 'gram' => 50, 'urt_jumlah' => 2, 'urt_satuan' => 'potong sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 5, 'nama' => 'Pete segar', 'gram' => 55, 'urt_jumlah' => 0.5, 'urt_satuan' => 'gelas', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Bit', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Buncis', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Brokoli', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Caisim', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Daun pakis', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Daun kemangi', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Genjer', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Jagung muda', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Jantung pisang', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Kembang kol', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Kapri muda', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Kucai', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Kacang panjang', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Kecipir', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Labu siam', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Labu waluh', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Pare', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Pepaya muda', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Rebung', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Toge kacang hijau', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Terong', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Wortel', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Bayam merah', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Daun melinjo', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 24,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Daun pepaya', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Daun singkong', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Kacang kapri', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Kluwih', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Melinjo', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 24,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Nangka muda', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 6, 'nama' => 'Toge kacang kedelai', 'gram' => 100, 'urt_jumlah' => 2, 'urt_satuan' => 'mangkuk sedang', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Anggur', 'gram' => 165, 'urt_jumlah' => 20, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Apel merah', 'gram' => 85, 'urt_jumlah' => 1, 'urt_satuan' => 'buah kecil', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Belimbing', 'gram' => 140, 'urt_jumlah' => 1, 'urt_satuan' => 'buah besar', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Blewah', 'gram' => 70, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Duku', 'gram' => 80, 'urt_jumlah' => 9, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Durian', 'gram' => 35, 'urt_jumlah' => 2, 'urt_satuan' => 'buah besar', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Jambu air', 'gram' => 110, 'urt_jumlah' => 2, 'urt_satuan' => 'buah besar', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Kolang kaling', 'gram' => 25, 'urt_jumlah' => 5, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Kedongdong', 'gram' => 120, 'urt_jumlah' => 2, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Leci', 'gram' => 15, 'urt_jumlah' => 10, 'urt_satuan' => 'buah', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Mangga', 'gram' => 90, 'urt_jumlah' => 0.75, 'urt_satuan' => 'buah besar', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Melon', 'gram' => 190, 'urt_jumlah' => 1, 'urt_satuan' => 'potong besar', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Pear', 'gram' => 85, 'urt_jumlah' => 0.5, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Nanas', 'gram' => 95, 'urt_jumlah' => 0.25, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Nangka masak', 'gram' => 45, 'urt_jumlah' => 3, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Pisang ambon', 'gram' => 50, 'urt_jumlah' => 1, 'urt_satuan' => 'buah', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Pepaya', 'gram' => 110, 'urt_jumlah' => 1, 'urt_satuan' => 'potong besar', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Rambutan', 'gram' => 75, 'urt_jumlah' => 8, 'urt_satuan' => 'buah', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Sawo', 'gram' => 55, 'urt_jumlah' => 1, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Sirsak', 'gram' => 60, 'urt_jumlah' => 0.5, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 7, 'nama' => 'Salak', 'gram' => 65, 'urt_jumlah' => 2, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 13, 'nama' => 'Gula', 'gram' => 13, 'urt_jumlah' => 1, 'urt_satuan' => 'sendok makan', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 8, 'nama' => 'Susu skim cair', 'gram' => 200, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 8, 'nama' => 'Tepung susu skim', 'gram' => 20, 'urt_jumlah' => 4, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 8, 'nama' => 'Yoghurt non fat', 'gram' => 120, 'urt_jumlah' => 0.67, 'urt_satuan' => 'gelas', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 9, 'nama' => 'Keju', 'gram' => 35, 'urt_jumlah' => 1, 'urt_satuan' => 'potong kecil', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 21,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 9, 'nama' => 'Susu kambing', 'gram' => 165, 'urt_jumlah' => 0.75, 'urt_satuan' => 'gelas', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 9, 'nama' => 'Susu kental manis', 'gram' => 100, 'urt_jumlah' => 0.5, 'urt_satuan' => 'gelas', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 22,
  1 => 23,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 9, 'nama' => 'Yoghurt susu penuh', 'gram' => 200, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 10, 'nama' => 'Susu kerbau', 'gram' => 100, 'urt_jumlah' => 0.5, 'urt_satuan' => 'gelas', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 22,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 10, 'nama' => 'Tepung susu penuh', 'gram' => 30, 'urt_jumlah' => 6, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 22,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 11, 'nama' => 'Alpukat (minyak)', 'gram' => 60, 'urt_jumlah' => 0.5, 'urt_satuan' => 'buah besar', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 11, 'nama' => 'Kacang almond', 'gram' => 10, 'urt_jumlah' => 7, 'urt_satuan' => 'buah', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 11, 'nama' => 'Minyak jagung', 'gram' => 5, 'urt_jumlah' => 1, 'urt_satuan' => 'sendok teh', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 11, 'nama' => 'Minyak kedelai', 'gram' => 5, 'urt_jumlah' => 1, 'urt_satuan' => 'sendok teh', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 11, 'nama' => 'Minyak zaitun', 'gram' => 5, 'urt_jumlah' => 1, 'urt_satuan' => 'sendok teh', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 11, 'nama' => 'Mayones', 'gram' => 20, 'urt_jumlah' => null, 'urt_satuan' => null, 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 11, 'nama' => 'Margarin jagung', 'gram' => 5, 'urt_jumlah' => null, 'urt_satuan' => null, 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 11, 'nama' => 'Kelapa', 'gram' => 15, 'urt_jumlah' => 1, 'urt_satuan' => 'potong kecil', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 22,
  1 => 23,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 11, 'nama' => 'Lemak babi/sapi', 'gram' => 5, 'urt_jumlah' => 1, 'urt_satuan' => 'potong kecil', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 22,
  1 => 23,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 11, 'nama' => 'Minyak kelapa', 'gram' => 5, 'urt_jumlah' => 1, 'urt_satuan' => 'sendok teh', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 22,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 11, 'nama' => 'Minyak kelapa sawit', 'gram' => 5, 'urt_jumlah' => 1, 'urt_satuan' => 'sendok teh', 'waktu_ids' => json_encode(array (
  0 => 1,
  1 => 3,
  2 => 5,
  3 => 7,
)), 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 22,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 11, 'nama' => 'Keju krim', 'gram' => 15, 'urt_jumlah' => 1, 'urt_satuan' => 'potong kecil', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 21,
  1 => 22,
  2 => 23,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 12, 'nama' => 'Agar-agar', 'gram' => null, 'urt_jumlah' => null, 'urt_satuan' => null, 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 12, 'nama' => 'Air kaldu', 'gram' => null, 'urt_jumlah' => null, 'urt_satuan' => null, 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 12, 'nama' => 'Air mineral', 'gram' => null, 'urt_jumlah' => null, 'urt_satuan' => null, 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 12, 'nama' => 'Cuka', 'gram' => null, 'urt_jumlah' => null, 'urt_satuan' => null, 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 12, 'nama' => 'Gula alternatif aspartam', 'gram' => null, 'urt_jumlah' => null, 'urt_satuan' => null, 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 12, 'nama' => 'Gelatin', 'gram' => null, 'urt_jumlah' => null, 'urt_satuan' => null, 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 12, 'nama' => 'Kecap', 'gram' => null, 'urt_jumlah' => null, 'urt_satuan' => null, 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => json_encode(array (
  0 => 21,
)), 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 12, 'nama' => 'Kopi', 'gram' => null, 'urt_jumlah' => null, 'urt_satuan' => null, 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 12, 'nama' => 'Teh', 'gram' => null, 'urt_jumlah' => null, 'urt_satuan' => null, 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 12, 'nama' => 'Gula alternatif sakarin', 'gram' => null, 'urt_jumlah' => null, 'urt_satuan' => null, 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 0, 'aktif' => true],
            ['golongan_id' => 8, 'nama' => 'Yogurt rendah lemak', 'gram' => 200, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => null, 'natrium_mg' => null, 'kalium_mg' => null, 'modifikasi_diet_larangan_ids' => null, 'urutan' => 41, 'aktif' => true],
        ];

        foreach ($rows as $row) {
            // ID di atas berasal dari database pengembang — terjemahkan lewat
            // nama supaya benar juga di instalasi baru (lihat IdSnapshot).
            $golonganId = IdSnapshot::golongan($row['golongan_id']);
            if ($golonganId === null) {
                continue;
            }

            $key = ['golongan_id' => $golonganId, 'nama' => $row['nama']];
            $values = $row;
            unset($values['golongan_id'], $values['nama']);
            $values['waktu_ids'] = IdSnapshot::waktuJson($values['waktu_ids']);
            $values['modifikasi_diet_larangan_ids'] = IdSnapshot::laranganJson($values['modifikasi_diet_larangan_ids']);
            $values['created_at'] = now();
            $values['updated_at'] = now();

            DB::table('bahans')->updateOrInsert($key, $values);
        }
    }

    public function down(): void
    {
        // Tidak menghapus data pada rollback — bahan ini sudah dipakai
        // sebagai referensi di Perencanaan/Food Recall yang sudah tersimpan.
    }
};