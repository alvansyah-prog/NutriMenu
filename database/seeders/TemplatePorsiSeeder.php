<?php

namespace Database\Seeders;

use App\Models\Golongan;
use App\Models\TemplatePorsi;
use Illuminate\Database\Seeder;

class TemplatePorsiSeeder extends Seeder
{
    /**
     * 2 template contoh/draft awal — masih perlu divalidasi ahli gizi.
     * Dinonaktifkan (bukan dihapus) sejak Template "Standar X kkal" di bawah
     * tersedia untuk kalori yang sama (1500 & 1700), supaya tidak bentrok/ganda
     * di pilihan otomatis wizard — dokter tetap bisa mengaktifkan lagi lewat
     * menu Template Porsi kalau perlu.
     */
    protected function seedContoh(): void
    {
        $rows = [
            [
                'nama' => 'CONTOH Template 1700 kkal (draft - perlu validasi ahli gizi)',
                'kalori_acuan' => 1700,
                'protein_acuan' => null,
                'kategori' => null,
                'porsi_per_golongan' => [1 => 4, 3 => 3, 5 => 2, 6 => 3, 7 => 5, 8 => 1, 11 => 6, 13 => 1],
                'urutan' => 0,
                'aktif' => false,
            ],
            [
                'nama' => 'CONTOH Template 1500 kkal (draft - perlu validasi ahli gizi)',
                'kalori_acuan' => 1500,
                'protein_acuan' => null,
                'kategori' => null,
                'porsi_per_golongan' => [1 => 4, 3 => 2, 5 => 2, 6 => 3, 7 => 4, 8 => 1, 11 => 5, 13 => 1],
                'urutan' => 1,
                'aktif' => false,
            ],
        ];

        foreach ($rows as $row) {
            TemplatePorsi::query()->updateOrCreate(['nama' => $row['nama']], $row);
        }
    }

    /**
     * Template "Standar X kkal" (800-3000, kelipatan 100) — porsi tiap
     * golongan dihitung dari nilai gizi Golongan yang SUDAH ADA di database
     * ini sendiri (bukan tabel eksternal), dengan target makro 15% protein /
     * 25% lemak / 60% karbohidrat dari energi, lalu dikoreksi halus lewat
     * porsi Gol Gula (granularitas terkecil, 25 kkal/porsi) supaya total
     * energi tiap template selalu dalam toleransi ±5% dari kalori acuannya —
     * threshold yang sama dipakai wizard untuk warna hijau/merah TOTAL AKTUAL
     * vs TARGET, jadi begitu dipakai porsinya langsung "hijau".
     *
     * Rasio makro & pemilihan sub-golongan (Lauk Hewani Lemak Sedang, split
     * protein hewani:nabati 60:40) adalah asumsi umum — silakan disesuaikan
     * lewat menu Template Porsi kalau institusi punya konvensi berbeda.
     */
    protected function seedStandar(): void
    {
        $golId = [
            'karbo' => 1,   // Gol I — Karbohidrat
            'hewani' => 3,  // Gol II — Lauk Hewani, Lemak Sedang
            'nabati' => 5,  // Gol III — Lauk Nabati
            'sayur' => 6,   // Gol IV — Sayur (B)
            'buah' => 7,    // Gol V — Buah
            'gula' => 13,   // Gol V — Gula
            'minyak' => 11, // Gol VII — Minyak/Lemak
        ];

        $g = Golongan::query()->whereIn('id', array_values($golId))->get()->keyBy('id');

        // Kalau golongan acuan di atas belum ada (mis. migrasi golongan lama
        // belum jalan), lewati saja — tidak ada dasar nilai gizi untuk dihitung.
        if ($g->count() < count($golId)) {
            return;
        }

        $porsiRound = fn ($v) => round(max(0, $v) * 2) / 2;

        $hitungTotalEnergi = function (array $porsi) use ($g) {
            $e = 0;
            foreach ($porsi as $id => $p) {
                $e += $p * $g[$id]->energi;
            }

            return $e;
        };

        $levels = range(800, 3000, 100);
        $urutan = 1;

        foreach ($levels as $kcal) {
            $proteinG = $kcal * 0.15 / 4;
            $lemakG = $kcal * 0.25 / 9;

            $sayurP = $kcal <= 1200 ? 2 : ($kcal <= 2200 ? 3 : 4);
            $buahP = $kcal <= 1200 ? 2 : ($kcal <= 2200 ? 3 : 4);
            $gulaP = 2;

            $hewaniP = $porsiRound(($proteinG * 0.6) / $g[$golId['hewani']]->protein);
            $nabatiP = $porsiRound(($proteinG * 0.4) / $g[$golId['nabati']]->protein);

            $lemakSoFar = $hewaniP * $g[$golId['hewani']]->lemak + $nabatiP * $g[$golId['nabati']]->lemak;
            $minyakP = $porsiRound(($lemakG - $lemakSoFar) / $g[$golId['minyak']]->lemak);

            $porsi = [
                $golId['hewani'] => $hewaniP,
                $golId['nabati'] => $nabatiP,
                $golId['sayur'] => $sayurP,
                $golId['buah'] => $buahP,
                $golId['gula'] => $gulaP,
                $golId['minyak'] => $minyakP,
            ];

            $energiLain = $hitungTotalEnergi($porsi);
            $porsi[$golId['karbo']] = $porsiRound(($kcal - $energiLain) / $g[$golId['karbo']]->energi);

            // Koreksi halus: geser porsi Gula (granularitas terkecil) di
            // rentang -3..+3 untuk cari kombinasi paling dekat ke kalori acuan.
            $best = $porsi;
            $bestDiff = abs($hitungTotalEnergi($porsi) - $kcal);
            for ($delta = -3; $delta <= 3; $delta += 0.5) {
                $try = $porsi;
                $try[$golId['gula']] = max(0, $porsi[$golId['gula']] + $delta);
                $diff = abs($hitungTotalEnergi($try) - $kcal);
                if ($diff < $bestDiff) {
                    $bestDiff = $diff;
                    $best = $try;
                }
            }
            $porsi = $best;

            $totalProtein = 0;
            foreach ($porsi as $id => $p) {
                $totalProtein += $p * $g[$id]->protein;
            }

            $porsiPerGolongan = array_filter($porsi, fn ($v) => $v > 0);

            TemplatePorsi::query()->updateOrCreate(
                ['nama' => "Standar {$kcal} kkal"],
                [
                    'kalori_acuan' => $kcal,
                    'protein_acuan' => round($totalProtein, 1),
                    'kategori' => null,
                    'porsi_per_golongan' => $porsiPerGolongan,
                    'urutan' => 10 + $urutan,
                    'aktif' => true,
                ]
            );

            $urutan++;
        }
    }

    public function run(): void
    {
        $this->seedContoh();
        $this->seedStandar();
    }
}
