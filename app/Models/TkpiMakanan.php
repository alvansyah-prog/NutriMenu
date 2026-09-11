<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TkpiMakanan extends Model
{
    protected $guarded = [];

    protected $casts = [
        'air_g' => 'float',
        'energi_kkal' => 'float',
        'protein_g' => 'float',
        'lemak_g' => 'float',
        'karbohidrat_g' => 'float',
        'serat_g' => 'float',
        'abu_g' => 'float',
        'kalsium_mg' => 'float',
        'fosfor_mg' => 'float',
        'besi_mg' => 'float',
        'natrium_mg' => 'float',
        'kalium_mg' => 'float',
        'tembaga_mg' => 'float',
        'seng_mg' => 'float',
        'retinol_mcg' => 'float',
        'betakaroten_mcg' => 'float',
        'karotentotal_mcg' => 'float',
        'tiamin_mg' => 'float',
        'riboflavin_mg' => 'float',
        'niasin_mg' => 'float',
        'vitamin_c_mg' => 'float',
        'urt_gram' => 'float',
        'bdd_persen' => 'integer',
        'urutan' => 'integer',
        'aktif' => 'boolean',
        'perlu_verifikasi' => 'boolean',
    ];

    /**
     * Hitung nilai gizi untuk sejumlah gram yang dikonsumsi, dari nilai per
     * 100 gram yang tersimpan (konvensi TKPI).
     */
    public function untukGram(float $gram): array
    {
        $faktor = $gram / 100;

        return [
            'energi' => round(($this->energi_kkal ?? 0) * $faktor, 1),
            'protein' => round(($this->protein_g ?? 0) * $faktor, 1),
            'lemak' => round(($this->lemak_g ?? 0) * $faktor, 1),
            'karbo' => round(($this->karbohidrat_g ?? 0) * $faktor, 1),
        ];
    }
}
