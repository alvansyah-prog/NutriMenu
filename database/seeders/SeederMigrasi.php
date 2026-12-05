<?php

namespace Database\Seeders;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * Menjalankan seeder dari dalam migration dengan aman di instalasi BARU.
 *
 * Masalahnya: seeder selalu berisi versi data TERBARU (kolom terbaru), tapi
 * migration yang memanggilnya bisa jalan di titik skema yang lebih lama —
 * mis. migration 27 Juli memanggil KategoriDiagnosisGiziSeeder yang sudah
 * memakai kolom `protein_default` (baru ada di migration 6 Agustus). Di
 * database yang sudah berjalan ini tidak terasa (migration lama sudah lewat),
 * tapi di database kosong (`migrate` dari nol, mis. Supabase) langsung gagal.
 *
 * Solusinya: coba jalankan seeder di dalam transaksi/savepoint. Kalau gagal
 * karena skema belum siap, batalkan perubahannya lalu TUNDA seeder itu —
 * migration terakhir (2026_12_05_000001_jalankan_seeder_tertunda) menjalankan
 * semua yang tertunda setelah seluruh skema lengkap. Error yang memang bukan
 * soal skema tetap muncul di sana.
 */
class SeederMigrasi
{
    /** @var array<class-string, true> urutan = urutan penundaan terakhir */
    private static array $tertunda = [];

    public static function jalankan(string $kelasSeeder): void
    {
        try {
            DB::transaction(fn () => (new $kelasSeeder())->run());
        } catch (QueryException $e) {
            unset(self::$tertunda[$kelasSeeder]);
            self::$tertunda[$kelasSeeder] = true;
        }
    }

    public static function jalankanTertunda(): void
    {
        $daftar = array_keys(self::$tertunda);
        self::$tertunda = [];

        foreach ($daftar as $kelasSeeder) {
            (new $kelasSeeder())->run();
        }
    }
}
