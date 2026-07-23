<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaktorStres extends Model
{
    protected $table = 'faktor_stres';

    protected $guarded = [];

    protected $casts = [
        'nilai' => 'float',
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];
}
