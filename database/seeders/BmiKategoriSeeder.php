<?php

namespace Database\Seeders;

use App\Models\BmiKategori;
use Illuminate\Database\Seeder;

class BmiKategoriSeeder extends Seeder
{
    public function run(): void
    {
        // batas_atas = ambang atas (eksklusif) kategori ini; null berarti
        // tidak ada batas atas (kategori tertinggi). Diurutkan otomatis oleh
        // BmiKategori::urutTerurut() saat dipakai, bukan lewat kolom urutan.
        $rows = [
            ['label' => 'Kurus (Underweight)', 'batas_atas' => 18.5],
            ['label' => 'Normal', 'batas_atas' => 23],
            ['label' => 'Berat Badan Lebih (Overweight)', 'batas_atas' => 25],
            ['label' => 'Obesitas I', 'batas_atas' => 30],
            ['label' => 'Obesitas II', 'batas_atas' => null],
        ];

        foreach ($rows as $row) {
            BmiKategori::query()->updateOrCreate(['label' => $row['label']], $row);
        }
    }
}
