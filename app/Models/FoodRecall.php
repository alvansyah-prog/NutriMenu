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
        $items = $this->items()->with(['bahan.golongan', 'waktuMakan'])->orderBy('urutan')->get();

        $totalEnergi = 0.0;
        $totalProtein = 0.0;
        $totalLemak = 0.0;
        $totalKarbo = 0.0;

        $rincian = [];

        foreach ($items as $item) {
            if ($item->bahan_id === null) {
                $energi = (float) ($item->energi_manual ?? 0);
                $protein = (float) ($item->protein_manual ?? 0);
                $lemak = (float) ($item->lemak_manual ?? 0);
                $karbo = (float) ($item->karbo_manual ?? 0);

                $totalEnergi += $energi;
                $totalProtein += $protein;
                $totalLemak += $lemak;
                $totalKarbo += $karbo;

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

            $totalEnergi += $energi;
            $totalProtein += $protein;
            $totalLemak += $lemak;
            $totalKarbo += $karbo;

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

        return [
            'total' => [
                'energi' => round($totalEnergi, 1),
                'protein' => round($totalProtein, 1),
                'lemak' => round($totalLemak, 1),
                'karbo' => round($totalKarbo, 1),
            ],
            'persen_makro' => [
                'protein' => $persenProtein,
                'lemak' => $persenLemak,
                'karbo' => $persenKarbo,
            ],
            'rincian' => $rincian,
        ];
    }
}
