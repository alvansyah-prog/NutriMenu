<?php

namespace Database\Seeders;

use App\Models\TemplatePorsi;
use Illuminate\Database\Seeder;

class TemplatePorsiSeeder extends Seeder
{
    /**
     * Template contoh/draft — masih perlu divalidasi ahli gizi sebelum
     * dipakai ke pasien sungguhan (lihat label "CONTOH...draft" pada nama).
     * Tetap disertakan sebagai starting point di instalasi baru, dokter bisa
     * mengubah/menambah lewat menu Template Porsi kapan saja.
     */
    public function run(): void
    {
        $rows = [
            [
                'nama' => 'CONTOH Template 1700 kkal (draft - perlu validasi ahli gizi)',
                'kalori_acuan' => 1700,
                'protein_acuan' => null,
                'kategori' => null,
                'porsi_per_golongan' => [1 => 4, 3 => 3, 5 => 2, 6 => 3, 7 => 5, 8 => 1, 11 => 6, 13 => 1],
                'urutan' => 0,
                'aktif' => true,
            ],
            [
                'nama' => 'CONTOH Template 1500 kkal (draft - perlu validasi ahli gizi)',
                'kalori_acuan' => 1500,
                'protein_acuan' => null,
                'kategori' => null,
                'porsi_per_golongan' => [1 => 4, 3 => 2, 5 => 2, 6 => 3, 7 => 4, 8 => 1, 11 => 5, 13 => 1],
                'urutan' => 1,
                'aktif' => true,
            ],
        ];

        foreach ($rows as $row) {
            TemplatePorsi::query()->updateOrCreate(['nama' => $row['nama']], $row);
        }
    }
}
