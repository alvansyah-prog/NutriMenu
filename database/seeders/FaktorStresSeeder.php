<?php

namespace Database\Seeders;

use App\Models\FaktorStres;
use Illuminate\Database\Seeder;

class FaktorStresSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            // Faktor Cedera/Operasi (Injury factor) — nilai median
            ['Operasi Ringan (Minor surgery)', 1.2],
            ['Operasi (Surgery, umum)', 1.2],
            ['Operasi Mayor (Major surgery)', 1.3],
            ['Kanker (Cancer)', 1.3],
            ['Kanker Cachexia', 1.4],
            ['Kanker + Operasi', 1.3],
            ['Kanker Cachexia + Operasi', 1.4],
            ['Operasi + Penurunan Berat Badan', 1.3],
            ['Kanker + Operasi + Penurunan Berat Badan', 1.3],
            ['Kanker + Penurunan Berat Badan', 1.45],
            ['Penurunan Berat Badan (Weight loss)', 1.1],

            // Faktor Stres Klinis (Stress factor)
            ['Pneumonia dengan ARDS', 1.25],
            ['Trauma Multipel', 1.5],
            ['Trauma dengan Cedera Kepala Tertutup', 1.6],

            // Faktor Aktivitas berbasis RMR/BEE — dibedakan Laki-laki/Perempuan
            // sesuai tabel acuan, kecuali level yang nilainya sama untuk keduanya.
            ['Istirahat Total/Sedentari (x RMR)', 1.2],
            ['Aktivitas Sangat Ringan (x RMR)', 1.3],
            ['Aktivitas Ringan - Laki-laki (x RMR)', 1.6],
            ['Aktivitas Ringan - Perempuan (x RMR)', 1.5],
            ['Aktivitas Sedang - Laki-laki (x RMR)', 1.7],
            ['Aktivitas Sedang - Perempuan (x RMR)', 1.6],
            ['Aktivitas Berat - Laki-laki (x RMR)', 2.1],
            ['Aktivitas Berat - Perempuan (x RMR)', 1.9],
            ['Aktivitas Ekstra Berat - Laki-laki (x RMR)', 2.4],
            ['Aktivitas Ekstra Berat - Perempuan (x RMR)', 2.2],

            // Faktor Aktivitas — konvensi alternatif berbasis BEE (unisex)
            ['Olahraga Ringan, 1-3 hari/minggu (x BEE)', 1.375],
            ['Olahraga Sedang, 3-5 hari/minggu (x BEE)', 1.55],
            ['Olahraga Berat, 6-7 hari/minggu (x BEE)', 1.725],
            ['Olahraga Sangat Berat, 2x/hari (x BEE)', 1.9],
        ];

        // updateOrCreate (bukan delete()+create()) — aman dijalankan ulang
        // lewat migrate tanpa mengubah ID baris yang sudah ada.
        foreach ($rows as $i => [$nama, $nilai]) {
            FaktorStres::query()->updateOrCreate(['nama' => $nama], [
                'nilai' => $nilai,
                'urutan' => $i + 1,
                'aktif' => true,
            ]);
        }
    }
}
