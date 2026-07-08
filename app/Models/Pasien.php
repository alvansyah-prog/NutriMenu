<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasien extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'usia' => 'integer',
        'bb' => 'float',
        'tb' => 'float',
    ];

    public function perencanaans(): HasMany
    {
        return $this->hasMany(Perencanaan::class);
    }

    public function getBmiAttribute(): ?float
    {
        if (!$this->bb || !$this->tb) {
            return null;
        }

        $tbMeter = $this->tb / 100;

        return round($this->bb / ($tbMeter * $tbMeter), 1);
    }

    public function getBmiKategoriAttribute(): ?string
    {
        $bmi = $this->bmi;

        if ($bmi === null) {
            return null;
        }

        return match (true) {
            $bmi < 18.5 => 'Kurus (Underweight)',
            $bmi < 25 => 'Normal',
            $bmi < 30 => 'Gemuk (Overweight)',
            default => 'Obesitas',
        };
    }

    public function getBbIdealAttribute(): ?float
    {
        if (!$this->tb) {
            return null;
        }

        $batas = $this->jenis_kelamin === 'P' ? 150 : 160;
        $dasar = $this->tb - 100;

        if ($this->tb >= $batas) {
            $dasar -= 0.1 * $dasar;
        }

        return round($dasar, 1);
    }

    public function getBbAdjustedAttribute(): ?float
    {
        $bbi = $this->bb_ideal;

        if ($bbi === null || !$this->bb) {
            return null;
        }

        return round($bbi + 0.25 * ($this->bb - $bbi), 1);
    }
}
