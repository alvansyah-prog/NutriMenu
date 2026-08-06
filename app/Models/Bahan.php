<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bahan extends Model
{
    protected $guarded = [];

    protected $casts = [
        'gram' => 'float',
        'urt_jumlah' => 'float',
        'natrium_mg' => 'float',
        'kalium_mg' => 'float',
        'waktu_ids' => 'array',
        'modifikasi_diet_larangan_ids' => 'array',
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];

    public function golongan(): BelongsTo
    {
        return $this->belongsTo(Golongan::class);
    }

    public function tkpiMakanan(): BelongsTo
    {
        return $this->belongsTo(TkpiMakanan::class);
    }

    public function cocokUntukWaktu(?int $waktuMakanId): bool
    {
        if (empty($this->waktu_ids)) {
            return true;
        }

        if (!$waktuMakanId) {
            return true;
        }

        return in_array($waktuMakanId, $this->waktu_ids);
    }

    // Bahan ini boleh disarankan untuk pasien kalau tidak satupun Modifikasi
    // Diet pasien (mis. Rendah Natrium) ada di daftar larangan bahan ini.
    // Default aman: kalau larangannya kosong, bahan ini cocok untuk siapa saja.
    public function cocokUntukModifikasiDiet(array $pasienModifikasiDietIds): bool
    {
        if (empty($this->modifikasi_diet_larangan_ids) || empty($pasienModifikasiDietIds)) {
            return true;
        }

        return empty(array_intersect($this->modifikasi_diet_larangan_ids, $pasienModifikasiDietIds));
    }

    public function gramScaled(float $porsi): ?float
    {
        if ($this->gram === null) {
            return null;
        }

        return round($this->gram * $porsi, 1);
    }

    public function urtScaled(float $porsi): ?string
    {
        if ($this->urt_jumlah === null) {
            return null;
        }

        $nilai = $this->urt_jumlah * $porsi;
        $angka = self::formatPecahan($nilai);
        $satuan = $this->urt_satuan ?? '';

        return trim("{$angka} {$satuan}");
    }

    public static function formatPecahan(float $nilai): string
    {
        $bulat = (int) floor($nilai + 1e-9);
        $sisa = round($nilai - $bulat, 2);

        // Catatan: sengaja berupa daftar pasangan, BUKAN array asosiatif dengan
        // kunci float — PHP memotong kunci array float menjadi int (0.25/0.33/0.5/...
        // semua menjadi kunci 0), sehingga entri saling menimpa.
        $pecahanList = [
            [0.25, '¼'],
            [0.33, '⅓'],
            [0.5, '½'],
            [0.67, '⅔'],
            [0.75, '¾'],
        ];

        $simbol = null;
        foreach ($pecahanList as [$nilaiPecahan, $lambang]) {
            if (abs($sisa - $nilaiPecahan) < 0.02) {
                $simbol = $lambang;
                break;
            }
        }

        if ($simbol === null) {
            if (abs($sisa) < 0.02) {
                return (string) $bulat;
            }

            return rtrim(rtrim(number_format($nilai, 2, ',', ''), '0'), ',');
        }

        return $bulat > 0 ? "{$bulat}{$simbol}" : $simbol;
    }
}
