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
        'kolesterol_mg' => 'float',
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

        // Tidak ada takaran "0,38 buah" di dapur — sisa pecahan SELALU
        // dibulatkan ke pecahan URT terdekat yang lazim dipakai (bukan cuma
        // diterima kalau persis/nyaris sama seperti sebelumnya, yang
        // sebelumnya membuat nilai ganjil mis. 0.375 lolos apa adanya jadi
        // "0,38"). Catatan: sengaja berupa daftar pasangan, BUKAN array
        // asosiatif dengan kunci float — PHP memotong kunci array float jadi
        // int (0.25/0.33/0.5/... semua menjadi kunci 0), entri saling menimpa.
        $pecahanList = [
            [0.0, ''],
            [0.25, '¼'],
            [0.33, '⅓'],
            [0.5, '½'],
            [0.67, '⅔'],
            [0.75, '¾'],
            [1.0, ''], // dibulatkan naik ke bilangan bulat berikutnya
        ];

        $terdekat = $pecahanList[0];
        $selisihTerkecil = abs($sisa - $terdekat[0]);
        foreach ($pecahanList as $pasangan) {
            $selisih = abs($sisa - $pasangan[0]);
            // "<=" (bukan "<") supaya kalau seri (mis. sisa 0.125 persis di
            // tengah antara 0 dan ¼), dibulatkan ke ATAS — URT "0 buah" untuk
            // porsi yang sebenarnya tidak nol terasa aneh dibanding "¼ buah".
            if ($selisih <= $selisihTerkecil) {
                $selisihTerkecil = $selisih;
                $terdekat = $pasangan;
            }
        }

        [$nilaiTerdekat, $simbol] = $terdekat;

        // "¼ buah" dianggap tidak praktis dipotong (keputusan dr. Widati) —
        // kalau pecahan terdekatnya jatuh ke seperempat, naikkan ke setengah,
        // BUKAN dibiarkan seperti pecahan lain (⅓/½/⅔/¾ tetap apa adanya).
        if ($nilaiTerdekat === 0.25) {
            $nilaiTerdekat = 0.5;
            $simbol = '½';
        }

        if ($nilaiTerdekat >= 1.0) {
            $bulat += 1;
            $simbol = '';
        }

        if ($simbol === '') {
            return (string) max($bulat, 0);
        }

        return $bulat > 0 ? "{$bulat}{$simbol}" : $simbol;
    }
}
