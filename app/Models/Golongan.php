<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Golongan extends Model
{
    protected $guarded = [];

    protected $casts = [
        'energi' => 'float',
        'protein' => 'float',
        'lemak' => 'float',
        'karbo' => 'float',
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];

    public function bahans(): HasMany
    {
        return $this->hasMany(Bahan::class);
    }

    public function getNamaLengkapAttribute(): string
    {
        return $this->sub ? "{$this->nama} ({$this->sub})" : $this->nama;
    }
}
