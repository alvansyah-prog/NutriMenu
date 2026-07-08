<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiPraktik extends Model
{
    protected $table = 'lokasi_praktiks';

    protected $guarded = [];

    protected $casts = [
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];
}
