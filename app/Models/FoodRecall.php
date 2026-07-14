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
     * Porsi tiap item diturunkan dari gram yang dimakan dibagi gram per
     * porsi bahan tsb, lalu dikalikan nilai gizi golongannya (bukan tabel
     * gizi per-bahan terpisah) — konsisten dengan mesin Perencanaan Menu.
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
