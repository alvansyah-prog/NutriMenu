<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class KategoriDiagnosisGizi extends Model
{
    protected $guarded = [];

    protected $casts = [
        'protein_min' => 'float',
        'protein_max' => 'float',
        'lemak_persen_min' => 'float',
        'lemak_persen_max' => 'float',
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];

    public function pasiens(): BelongsToMany
    {
        return $this->belongsToMany(Pasien::class, 'pasien_kategori_diagnosis_gizi');
    }
}
