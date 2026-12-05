<?php

namespace Database\Seeders;

use App\Models\Golongan;
use App\Models\KategoriDiagnosisGizi;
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
            $porsi = [];
            foreach ($row['porsi_per_golongan'] as $idSnapshot => $jumlah) {
                if ($id = IdSnapshot::golongan($idSnapshot)) {
                    $porsi[$id] = $jumlah;
                }
            }
            $row['porsi_per_golongan'] = $porsi;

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

        // ID di atas versi database pengembang — terjemahkan lewat nama.
        $golId = array_filter(array_map([IdSnapshot::class, 'golongan'], $golId));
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

    /**
     * Revisi 6 Agustus 2026 — generate Template Porsi PER DIAGNOSIS (bukan
     * generik) untuk tiap level 800-3000 kkal, dari "Tabel final database
     * kebutuhan makronutrien aplikasi" (28 diagnosis, lihat
     * KategoriDiagnosisGiziSeeder::seedRevisiAgustus2026). Algoritma sama
     * dengan seedStandar() di atas (porsi Sayur/Buah/Gula tetap, Hewani &
     * Nabati dari target protein split 60:40, Minyak dari sisa target lemak,
     * Karbo dari sisa energi, dikoreksi halus lewat Gula), HANYA beda target
     * makro: protein & lemak ikut nilai diagnosis, bukan 15%/25% generik.
     *
     * Tabel dokter memberi Protein dalam g/kgBB — tapi Template Porsi murni
     * berbasis kalori (tanpa BB pasien nyata). Untuk starting point otomatis
     * ini, BB acuan diturunkan dari kalori dengan asumsi 25 kkal/kgBB
     * (disepakati dengan dokter sebagai basis energi klinis umum), BUKAN BB
     * pasien sesungguhnya — nutrisionis tetap perlu sesuaikan porsi manual
     * lewat menu Template Porsi sesuai kondisi pasien aktual.
     *
     * `kategori` diisi nama diagnosis, sehingga template ini TIDAK ikut
     * auto-match kalori+protein (lihat findNearestTemplate di wizard) dan
     * hanya bisa dipilih manual dari dropdown Template Porsi.
     */
    protected function seedRevisiDiagnosis(): void
    {
        $golId = [
            'karbo' => 1,
            'hewani' => 3,
            'nabati' => 5,
            'sayur' => 6,
            'buah' => 7,
            'gula' => 13,
            'minyak' => 11,
        ];

        // ID di atas versi database pengembang — terjemahkan lewat nama.
        $golId = array_filter(array_map([IdSnapshot::class, 'golongan'], $golId));
        $g = Golongan::query()->whereIn('id', array_values($golId))->get()->keyBy('id');

        if ($g->count() < count($golId)) {
            return;
        }

        $diagnosisList = KategoriDiagnosisGizi::query()
            ->where('kelompok', 'Revisi 6 Agustus 2026 (ESPEN/ASPEN/KDIGO dkk)')
            ->orderBy('urutan')
            ->get(['nama', 'protein_default', 'protein_min', 'lemak_persen_min']);

        if ($diagnosisList->isEmpty()) {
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

        $kkalPerKgBbAcuan = 25;
        $levels = range(800, 3000, 100);
        $urutan = 2000;

        foreach ($diagnosisList as $diag) {
            $proteinPerKgBb = $diag->protein_default ?? $diag->protein_min;
            if (! $proteinPerKgBb) {
                continue;
            }
            $lemakPersen = $diag->lemak_persen_min ?: 30;

            foreach ($levels as $kcal) {
                $bbAcuan = $kcal / $kkalPerKgBbAcuan;
                $proteinG = $proteinPerKgBb * $bbAcuan;
                $lemakG = $kcal * $lemakPersen / 100 / 9;

                $sayurP = $kcal <= 1200 ? 2 : ($kcal <= 2200 ? 3 : 4);
                $buahP = $sayurP;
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
                    ['nama' => "{$diag->nama} — {$kcal} kkal"],
                    [
                        'kalori_acuan' => $kcal,
                        'protein_acuan' => round($totalProtein, 1),
                        'kategori' => $diag->nama,
                        'porsi_per_golongan' => $porsiPerGolongan,
                        'urutan' => $urutan,
                        'aktif' => true,
                    ]
                );

                $urutan++;
            }
        }
    }

    public function run(): void
    {
        $this->seedContoh();
        $this->seedStandar();
        $this->seedRevisiDiagnosis();
    }
}
