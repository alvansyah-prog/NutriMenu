<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Perencanaan extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
        'kalori' => 'integer',
        'protein' => 'float',
        'lemak' => 'float',
        'karbo' => 'float',
        'slots' => 'array',
        'porsi' => 'array',
        'edukasi_ids' => 'array',
    ];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    /**
     * Hitung rekap aktual (energi/protein/lemak/karbo total & per slot)
     * berdasarkan porsi tersimpan dan nilai gizi golongan saat ini.
     */
    public function hitungAktual(): array
    {
        $golongans = Golongan::query()->orderBy('urutan')->get()->keyBy('id');
        $slots = $this->slots ?? [];
        $porsi = $this->porsi ?? [];

        $perSlot = [];
        foreach ($slots as $index => $slot) {
            $perSlot[$index] = [
                'energi' => 0.0,
                'protein' => 0.0,
                'lemak' => 0.0,
                'karbo' => 0.0,
            ];
        }

        $totalEnergi = 0.0;
        $totalProtein = 0.0;
        $totalLemak = 0.0;
        $totalKarbo = 0.0;

        $perGolongan = [];

        foreach ($porsi as $golonganId => $slotPorsi) {
            $golongan = $golongans->get((int) $golonganId);

            if (!$golongan) {
                continue;
            }

            $totalPorsiGolongan = 0.0;

            foreach ($slotPorsi as $slotIndex => $jumlah) {
                $jumlah = (float) $jumlah;

                if ($jumlah <= 0) {
                    continue;
                }

                $totalPorsiGolongan += $jumlah;

                $energi = $jumlah * $golongan->energi;
                $protein = $jumlah * $golongan->protein;
                $lemak = $jumlah * $golongan->lemak;
                $karbo = $jumlah * $golongan->karbo;

                $totalEnergi += $energi;
                $totalProtein += $protein;
                $totalLemak += $lemak;
                $totalKarbo += $karbo;

                if (isset($perSlot[$slotIndex])) {
                    $perSlot[$slotIndex]['energi'] += $energi;
                    $perSlot[$slotIndex]['protein'] += $protein;
                    $perSlot[$slotIndex]['lemak'] += $lemak;
                    $perSlot[$slotIndex]['karbo'] += $karbo;
                }
            }

            if ($totalPorsiGolongan > 0) {
                $perGolongan[$golonganId] = [
                    'golongan' => $golongan,
                    'total_porsi' => $totalPorsiGolongan,
                    'energi' => $totalPorsiGolongan * $golongan->energi,
                    'protein' => $totalPorsiGolongan * $golongan->protein,
                    'lemak' => $totalPorsiGolongan * $golongan->lemak,
                    'karbo' => $totalPorsiGolongan * $golongan->karbo,
                ];
            }
        }

        $energiDariMakro = ($totalProtein * 4) + ($totalLemak * 9) + ($totalKarbo * 4);

        return [
            'total' => [
                'energi' => round($totalEnergi, 1),
                'protein' => round($totalProtein, 1),
                'lemak' => round($totalLemak, 1),
                'karbo' => round($totalKarbo, 1),
            ],
            'persen_makro' => [
                'protein' => $energiDariMakro > 0 ? round(($totalProtein * 4 / $energiDariMakro) * 100, 1) : 0,
                'lemak' => $energiDariMakro > 0 ? round(($totalLemak * 9 / $energiDariMakro) * 100, 1) : 0,
                'karbo' => $energiDariMakro > 0 ? round(($totalKarbo * 4 / $energiDariMakro) * 100, 1) : 0,
            ],
            'per_slot' => $perSlot,
            'per_golongan' => $perGolongan,
        ];
    }
}
