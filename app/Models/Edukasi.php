<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Edukasi extends Model
{
    protected $guarded = [];

    protected $casts = [
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];
}
