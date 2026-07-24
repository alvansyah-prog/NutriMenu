<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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

    public function kategoriDiagnosisGizis(): BelongsToMany
    {
        return $this->belongsToMany(KategoriDiagnosisGizi::class, 'pasien_kategori_diagnosis_gizi');
    }

    public function modifikasiDiets(): BelongsToMany
    {
        return $this->belongsToMany(ModifikasiDiet::class, 'pasien_modifikasi_diet');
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

        return BmiKategori::kategoriUntuk($bmi);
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

    // Energi Basal (Basal Energy Expenditure) — rumus Harris-Benedict (1919),
    // memakai BB aktual (bukan BB Ideal/Adjusted) sesuai konvensi rumus aslinya.
    public function getEnergiBasalAttribute(): ?float
    {
        if (!$this->bb || !$this->tb || !$this->usia) {
            return null;
        }

        if ($this->jenis_kelamin === 'L') {
            $bee = 66.5 + (13.75 * $this->bb) + (5.003 * $this->tb) - (6.775 * $this->usia);
        } else {
            $bee = 655.1 + (9.563 * $this->bb) + (1.850 * $this->tb) - (4.676 * $this->usia);
        }

        return round($bee, 1);
    }
}
