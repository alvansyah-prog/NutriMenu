<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;

/**
 * Menerjemahkan ID mentah di migration snapshot ke ID sebenarnya di database
 * yang sedang dimigrasi, lewat NAMA.
 *
 * Migration snapshot (2026_07_27_000010, 2026_09_14_111401) serta
 * BahanMakananDbmpSeeder & TemplatePorsiSeeder ditulis memakai ID dari
 * database pengembang yang susunannya berbeda dengan instalasi baru —
 * mis. di sana golongan 8 = Susu Rendah Lemak & 13 = Gula (Gula hasil pecahan
 * belakangan), sedangkan di instalasi baru 8 = Gula. Tanpa terjemahan ini,
 * bahan masuk ke golongan / waktu makan / larangan diet yang salah tanpa error.
 */
class IdSnapshot
{
    /** ID golongan di snapshot => [nama, sub] */
    private const GOLONGAN = [
        1 => ['Gol I — Karbohidrat', null],
        2 => ['Gol II — Lauk Hewani', 'Rendah Lemak'],
        3 => ['Gol II — Lauk Hewani', 'Lemak Sedang'],
        4 => ['Gol II — Lauk Hewani', 'Tinggi Lemak'],
        5 => ['Gol III — Lauk Nabati', null],
        6 => ['Gol IV — Sayur (B)', null],
        7 => ['Gol V — Buah', null],
        8 => ['Gol VI — Susu', 'Rendah Lemak'],
        9 => ['Gol VI — Susu', 'Lemak Sedang'],
        10 => ['Gol VI — Susu', 'Tinggi Lemak'],
        11 => ['Gol VII — Minyak/Lemak', null],
        12 => ['Gol VIII — Tanpa Kalori', null],
        13 => ['Gol V — Gula', null],
    ];

    /** ID waktu makan di snapshot => nama */
    private const WAKTU = [
        1 => 'Makan Pagi',
        2 => 'Selingan Pagi',
        3 => 'Makan Siang',
        4 => 'Selingan Sore',
        5 => 'Makan Malam',
        7 => 'Sarapan',
    ];

    /** ID modifikasi diet (larangan) di snapshot => nama */
    private const LARANGAN = [
        21 => 'Rendah Natrium',
        22 => 'Rendah Lemak',
        23 => 'Rendah Kolesterol',
        24 => 'Rendah Purin',
    ];

    private static array $cache = [];

    public static function golongan(int $idSnapshot): ?int
    {
        [$nama, $sub] = self::GOLONGAN[$idSnapshot] ?? [null, null];
        if ($nama === null) {
            return null;
        }

        return self::$cache["g:$idSnapshot"] ??= DB::table('golongans')
            ->where('nama', $nama)
            ->when($sub === null, fn ($q) => $q->whereNull('sub'), fn ($q) => $q->where('sub', $sub))
            ->value('id');
    }

    /** JSON array ID waktu makan versi snapshot -> JSON versi database ini. */
    public static function waktuJson(?string $json): ?string
    {
        return self::petakanJson($json, self::WAKTU, 'waktu_makans', 'w');
    }

    /** JSON array ID larangan diet versi snapshot -> JSON versi database ini. */
    public static function laranganJson(?string $json): ?string
    {
        return self::petakanJson($json, self::LARANGAN, 'modifikasi_diets', 'm');
    }

    private static function petakanJson(?string $json, array $peta, string $tabel, string $prefix): ?string
    {
        if ($json === null) {
            return null;
        }

        $hasil = [];
        foreach (json_decode($json, true) ?: [] as $idSnapshot) {
            $nama = $peta[$idSnapshot] ?? null;
            $id = $nama === null ? null
                : (self::$cache["$prefix:$idSnapshot"] ??= DB::table($tabel)->where('nama', $nama)->value('id'));
            if ($id !== null) {
                $hasil[] = (int) $id;
            }
        }

        return $hasil ? json_encode($hasil) : null;
    }
}
