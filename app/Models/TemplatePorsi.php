<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemplatePorsi extends Model
{
    protected $guarded = [];

    protected $casts = [
        'kalori_acuan' => 'integer',
        'protein_acuan' => 'float',
        'porsi_per_golongan' => 'array',
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];
}
