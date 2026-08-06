<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class KategoriDiagnosisGizi extends Model
{
    protected $guarded = [];

    protected $casts = [
        'energi_kkal_per_kgbb_min' => 'float',
        'energi_kkal_per_kgbb_max' => 'float',
        'protein_min' => 'float',
        'protein_default' => 'float',
        'protein_max' => 'float',
        'lemak_persen_min' => 'float',
        'lemak_persen_max' => 'float',
        'karbo_persen_min' => 'float',
        'karbo_persen_max' => 'float',
        'serat_g_per_hari_min' => 'float',
        'serat_g_per_hari_max' => 'float',
        'cairan_ml_per_kgbb_min' => 'float',
        'cairan_ml_per_kgbb_max' => 'float',
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];

    public function pasiens(): BelongsToMany
    {
        return $this->belongsToMany(Pasien::class, 'pasien_kategori_diagnosis_gizi');
    }
}
