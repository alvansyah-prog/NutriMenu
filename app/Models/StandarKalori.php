<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandarKalori extends Model
{
    protected $guarded = [];

    protected $casts = [
        'kalori' => 'integer',
        'protein' => 'float',
        'lemak' => 'float',
        'karbo' => 'float',
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];
}
