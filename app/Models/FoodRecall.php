<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FoodRecall extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
        'kalori_target' => 'integer',
        'protein_target' => 'float',
        'lemak_target' => 'float',
        'karbo_target' => 'float',
    ];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    public function perencanaan(): BelongsTo
    {
        return $this->belongsTo(Perencanaan::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(FoodRecallItem::class);
    }

    /**
     * Hitung rekap gizi asupan 24 jam dari item yang tercatat.
     * Item dari daftar bahan: porsi diturunkan dari gram yang dimakan dibagi
     * gram per porsi bahan tsb, dikalikan nilai gizi golongannya — konsisten
     * dengan mesin Perencanaan Menu. Item manual (bahan_id kosong, mis.
     * jajanan yang belum ada di daftar): nilai gizinya diambil langsung dari
     * input manual, tidak lewat konversi porsi/golongan.
     */
    public function hitungAktual(): array
    {
        $items = $this->items()->with(['bahan.golongan', 'tkpiMakanan', 'waktuMakan'])->orderBy('urutan')->get();

        $totalEnergi = 0.0;
        $totalProtein = 0.0;
        $totalLemak = 0.0;
        $totalKarbo = 0.0;
        $totalNatrium = 0.0;
        $totalKalium = 0.0;
        $totalKolesterol = 0.0;

        // Natrium/Kalium/Kolesterol opsional di master Bahan & TKPI — kalau
        // SATU SAJA item tercatat tanpa data nutrien ini (termasuk item
        // manual, yang memang tidak punya kolomnya sama sekali), totalnya
        // dianggap TIDAK LENGKAP (under-estimate), bukan "asupannya nol".
        $tidakLengkap = ['natrium' => false, 'kalium' => false, 'kolesterol' => false];

        $rincian = [];

        foreach ($items as $item) {
            if ($item->tkpi_makanan_id !== null && $item->tkpiMakanan) {
                $gizi = $item->tkpiMakanan->untukGram($item->gram_dimakan);

                $totalEnergi += $gizi['energi'];
                $totalProtein += $gizi['protein'];
                $totalLemak += $gizi['lemak'];
                $totalKarbo += $gizi['karbo'];
                $totalNatrium += $gizi['natrium'] ?? 0;
                $totalKalium += $gizi['kalium'] ?? 0;
                $totalKolesterol += $gizi['kolesterol'] ?? 0;
                $tidakLengkap['natrium'] = $tidakLengkap['natrium'] || $gizi['natrium'] === null;
                $tidakLengkap['kalium'] = $tidakLengkap['kalium'] || $gizi['kalium'] === null;
                $tidakLengkap['kolesterol'] = $tidakLengkap['kolesterol'] || $gizi['kolesterol'] === null;

                $rincian[] = [
                    'item' => $item,
                    'bahan' => null,
                    'golongan' => null,
                    'nama_tampil' => $item->tkpiMakanan->nama,
                    'porsi' => null,
                    'energi' => $gizi['energi'],
                    'protein' => $gizi['protein'],
                    'lemak' => $gizi['lemak'],
                    'karbo' => $gizi['karbo'],
                    'natrium' => $gizi['natrium'],
                    'kalium' => $gizi['kalium'],
                    'kolesterol' => $gizi['kolesterol'],
                ];

                continue;
            }

            if ($item->bahan_id === null) {
                $energi = (float) ($item->energi_manual ?? 0);
                $protein = (float) ($item->protein_manual ?? 0);
                $lemak = (float) ($item->lemak_manual ?? 0);
                $karbo = (float) ($item->karbo_manual ?? 0);

                $totalEnergi += $energi;
                $totalProtein += $protein;
                $totalLemak += $lemak;
                $totalKarbo += $karbo;
                // Input manual tidak punya field Natrium/Kalium/Kolesterol
                // sama sekali — selalu dianggap tidak lengkap.
                $tidakLengkap['natrium'] = true;
                $tidakLengkap['kalium'] = true;
                $tidakLengkap['kolesterol'] = true;

                $rincian[] = [
                    'item' => $item,
                    'bahan' => null,
                    'golongan' => null,
                    'nama_tampil' => $item->nama_manual,
                    'porsi' => null,
                    'energi' => round($energi, 1),
                    'protein' => round($protein, 1),
                    'lemak' => round($lemak, 1),
                    'karbo' => round($karbo, 1),
                    'natrium' => null,
                    'kalium' => null,
                    'kolesterol' => null,
                ];

                continue;
            }

            $bahan = $item->bahan;
            $golongan = $bahan?->golongan;

            if (!$bahan || !$golongan || !$bahan->gram) {
                continue;
            }

            $porsi = $item->gram_dimakan / $bahan->gram;

            $energi = $porsi * $golongan->energi;
            $protein = $porsi * $golongan->protein;
            $lemak = $porsi * $golongan->lemak;
            $karbo = $porsi * $golongan->karbo;
            $natrium = $bahan->natrium_mg !== null ? $porsi * $bahan->natrium_mg : null;
            $kalium = $bahan->kalium_mg !== null ? $porsi * $bahan->kalium_mg : null;
            $kolesterol = $bahan->kolesterol_mg !== null ? $porsi * $bahan->kolesterol_mg : null;

            $totalEnergi += $energi;
            $totalProtein += $protein;
            $totalLemak += $lemak;
            $totalKarbo += $karbo;
            $totalNatrium += $natrium ?? 0;
            $totalKalium += $kalium ?? 0;
            $totalKolesterol += $kolesterol ?? 0;
            $tidakLengkap['natrium'] = $tidakLengkap['natrium'] || $natrium === null;
            $tidakLengkap['kalium'] = $tidakLengkap['kalium'] || $kalium === null;
            $tidakLengkap['kolesterol'] = $tidakLengkap['kolesterol'] || $kolesterol === null;

            $rincian[] = [
                'item' => $item,
                'bahan' => $bahan,
                'golongan' => $golongan,
                'nama_tampil' => $bahan->nama,
                'porsi' => round($porsi, 2),
                'energi' => round($energi, 1),
                'protein' => round($protein, 1),
                'lemak' => round($lemak, 1),
                'karbo' => round($karbo, 1),
                'natrium' => $natrium !== null ? round($natrium, 1) : null,
                'kalium' => $kalium !== null ? round($kalium, 1) : null,
                'kolesterol' => $kolesterol !== null ? round($kolesterol, 1) : null,
            ];
        }

        // %Protein & %Lemak dari energi TOTAL aktual, %Karbo = sisa — konvensi
        // yang sama dengan Perencanaan::hitungAktual() agar konsisten dan sudah
        // tercocokkan presisinya dengan worksheet Excel dokter.
        $persenProtein = 0;
        $persenLemak = 0;
        $persenKarbo = 0;

        if ($totalEnergi > 0) {
            $persenProtein = (int) round($totalProtein * 4 / $totalEnergi * 100);
            $persenLemak = (int) round($totalLemak * 9 / $totalEnergi * 100);
            $persenKarbo = 100 - $persenProtein - $persenLemak;
        }

        $totalBulat = [
            'energi' => round($totalEnergi, 1),
            'protein' => round($totalProtein, 1),
            'lemak' => round($totalLemak, 1),
            'karbo' => round($totalKarbo, 1),
            'natrium' => round($totalNatrium, 1),
            'kalium' => round($totalKalium, 1),
            'kolesterol' => round($totalKolesterol, 1),
        ];

        return [
            'total' => $totalBulat,
            'persen_makro' => [
                'protein' => $persenProtein,
                'lemak' => $persenLemak,
                'karbo' => $persenKarbo,
            ],
            'rincian' => $rincian,
            'verdict' => $this->verdictGizi($totalBulat),
            'verdict_elektrolit' => $this->verdictElektrolit($totalBulat),
            'data_tidak_lengkap' => $tidakLengkap,
        ];
    }

    /**
     * Bandingkan asupan aktual terhadap target (dari Perencanaan pasien) dan
     * simpulkan Kurang/Sesuai/Berlebih per komponen gizi — <90% target =
     * Kurang, 90-110% = Sesuai, >110% = Berlebih. Null kalau targetnya
     * sendiri belum diisi (tidak ada acuan untuk dibandingkan).
     */
    public function verdictGizi(array $aktualTotal): array
    {
        $bandingkan = function (?float $target, float $aktual): ?string {
            if (!$target) {
                return null;
            }

            $persen = $aktual / $target * 100;

            if ($persen < 90) {
                return 'Kurang';
            }

            if ($persen > 110) {
                return 'Berlebih';
            }

            return 'Sesuai';
        };

        return [
            'energi' => $bandingkan($this->kalori_target, $aktualTotal['energi']),
            'protein' => $bandingkan($this->protein_target, $aktualTotal['protein']),
            'lemak' => $bandingkan($this->lemak_target, $aktualTotal['lemak']),
            'karbo' => $bandingkan($this->karbo_target, $aktualTotal['karbo']),
        ];
    }

    /**
     * Bandingkan asupan Natrium/Kalium/Kolesterol terhadap BATAS ANJURAN UMUM
     * (bukan target per-pasien seperti verdictGizi() — diambil dari Pengaturan,
     * jadi admin/dokter bisa ubah tanpa ganti kode, lihat Pengaturan::get()).
     * Natrium & Kolesterol cuma punya batas MAKSIMAL (kelebihan = "Berlebih").
     * Kalium bisa punya batas minimal & maksimal sekaligus (kekurangan kalium
     * juga masalah gizi, beda dari Natrium/Kolesterol). Null kalau batasnya
     * sendiri belum diisi di Pengaturan (tidak ada acuan untuk dibandingkan).
     */
    public function verdictElektrolit(array $aktualTotal): array
    {
        $natriumMaks = Pengaturan::get('natrium_maks_mg');
        $kaliumMin = Pengaturan::get('kalium_min_mg');
        $kaliumMaks = Pengaturan::get('kalium_maks_mg');
        $kolesterolMaks = Pengaturan::get('kolesterol_maks_mg');

        $bandingkanMaks = function ($batasMaks, float $aktual): ?string {
            if (!$batasMaks) {
                return null;
            }

            return $aktual > (float) $batasMaks ? 'Berlebih' : 'Sesuai';
        };

        $bandingkanRentang = function ($batasMin, $batasMaks, float $aktual): ?string {
            if (!$batasMin && !$batasMaks) {
                return null;
            }

            if ($batasMin && $aktual < (float) $batasMin) {
                return 'Kurang';
            }

            if ($batasMaks && $aktual > (float) $batasMaks) {
                return 'Berlebih';
            }

            return 'Sesuai';
        };

        return [
            'natrium' => $bandingkanMaks($natriumMaks, $aktualTotal['natrium']),
            'kalium' => $bandingkanRentang($kaliumMin, $kaliumMaks, $aktualTotal['kalium']),
            'kolesterol' => $bandingkanMaks($kolesterolMaks, $aktualTotal['kolesterol']),
            'batas' => [
                'natrium_maks' => $natriumMaks !== null ? (float) $natriumMaks : null,
                'kalium_min' => $kaliumMin !== null ? (float) $kaliumMin : null,
                'kalium_maks' => $kaliumMaks !== null ? (float) $kaliumMaks : null,
                'kolesterol_maks' => $kolesterolMaks !== null ? (float) $kolesterolMaks : null,
            ],
        ];
    }
}
