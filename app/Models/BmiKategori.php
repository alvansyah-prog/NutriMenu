<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BmiKategori extends Model
{
    protected $guarded = [];

    protected $casts = [
        'batas_atas' => 'float',
    ];

    public static function urutTerurut()
    {
        return static::query()
            ->orderByRaw('batas_atas IS NULL')
            ->orderBy('batas_atas')
            ->get();
    }

    public static function kategoriUntuk(float $bmi): ?string
    {
        $kategoris = static::urutTerurut();

        if ($kategoris->isEmpty()) {
            return null;
        }

        foreach ($kategoris as $kategori) {
            if ($kategori->batas_atas === null || $bmi < $kategori->batas_atas) {
                return $kategori->label;
            }
        }

        return null;
    }
}
