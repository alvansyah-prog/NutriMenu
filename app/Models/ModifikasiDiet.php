<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ModifikasiDiet extends Model
{
    protected $guarded = [];

    protected $casts = [
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];

    public function pasiens(): BelongsToMany
    {
        return $this->belongsToMany(Pasien::class, 'pasien_modifikasi_diet');
    }
}
