<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaktuMakan extends Model
{
    protected $guarded = [];

    protected $casts = [
        'persen_default' => 'float',
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];
}
