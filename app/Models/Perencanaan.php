<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Perencanaan extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
        'kalori' => 'integer',
        'protein' => 'float',
        'lemak' => 'float',
        'karbo' => 'float',
        'bb_acuan_manual' => 'float',
        'energi_manual_kkal_per_kgbb' => 'float',
        'protein_manual_g_per_kgbb' => 'float',
        'slots' => 'array',
        'porsi' => 'array',
        'bahan_pilihan' => 'array',
        'bahan_porsi' => 'array',
        'teks_override' => 'array',
        'edukasi_ids' => 'array',
    ];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    /**
     * Ambil daftar ID bahan yang dipilih untuk slot+golongan tertentu, dengan
     * aman terhadap format lama (sebelum bahan_pilihan dipecah per waktu
     * makan, strukturnya cuma {golongan_id: [bahan_id]} tanpa slot) — kalau
     * data yang tersimpan ternyata bukan array di level yang diharapkan,
     * dianggap belum ada yang dipilih (bukan error).
     */
    public function bahanTerpilihUntuk($slotIndex, $golonganId): array
    {
        $level1 = $this->bahan_pilihan[$slotIndex] ?? null;
        if (!is_array($level1)) {
            return [];
        }

        $level2 = $level1[$golonganId] ?? null;
        if (!is_array($level2)) {
            return [];
        }

        return array_map('intval', $level2);
    }

    /**
     * Ambil pembagian porsi manual (kombinasi bahan) untuk slot+golongan
     * tertentu — {bahan_id: porsi}, cuma entri berporsi > 0. Kalau kosong,
     * berarti golongan+slot ini masih mode "pilih salah satu" (semua bahan
     * di bahanTerpilihUntuk() dianggap setara, dapat porsi golongan penuh)
     * — lihat catatan migration bahan_porsi. Aman terhadap format data yang
     * tidak terduga, sama seperti bahanTerpilihUntuk().
     */
    public function bahanPorsiUntuk($slotIndex, $golonganId): array
    {
        $level1 = $this->bahan_porsi[$slotIndex] ?? null;
        if (!is_array($level1)) {
            return [];
        }

        $level2 = $level1[$golonganId] ?? null;
        if (!is_array($level2)) {
            return [];
        }

        $hasil = [];
        foreach ($level2 as $bahanId => $porsi) {
            $porsi = (float) $porsi;
            if ($porsi > 0) {
                $hasil[(int) $bahanId] = $porsi;
            }
        }

        return $hasil;
    }

    /**
     * Teks manual (hasil ketik ulang dokter langsung di halaman cetak) untuk
     * satu baris kategori pada satu slot, kalau ada — null berarti belum
     * pernah di-override, baris itu tetap ditampilkan dari hasil hitung
     * otomatis (bahan_pilihan/bahan_porsi) seperti biasa.
     */
    public function teksOverrideUntuk($slotIndex, $key): ?string
    {
        $teks = $this->teks_override[$slotIndex][$key] ?? null;

        return is_string($teks) && $teks !== '' ? $teks : null;
    }

    /**
     * Isi bahan_pilihan AWAL dari master data Bahan Makanan Umum (dicocokkan
     * per waktu makan + golongan yang porsinya > 0), supaya nutrisionis tidak
     * perlu mencentang satu-satu tiap bikin rencana baru. Dipanggil SEKALI
     * saat plan baru dibuat (bukan tiap render show()), supaya sesudahnya
     * pilihan yang disimpan pengguna — termasuk kalau sengaja dikosongkan —
     * tidak pernah ditimpa ulang oleh master data ini.
     */
    public function seedBahanPilihanDariMasterUmum(): void
    {
        $pasienModifikasiDietIds = $this->pasien->modifikasiDiets->pluck('id')->all();

        $bahanUmumByWaktu = BahanMakananUmum::query()->where('aktif', true)
            ->with('bahan')
            ->get()
            ->groupBy('waktu_makan_id');

        if ($bahanUmumByWaktu->isEmpty()) {
            return;
        }

        $bahanPilihan = [];

        foreach ($this->slots as $index => $slot) {
            $waktuMakanId = $slot['waktu_makan_id'] ?? null;
            $daftarUmum = $waktuMakanId ? $bahanUmumByWaktu->get($waktuMakanId) : null;

            if (!$daftarUmum) {
                continue;
            }

            foreach ($this->porsi as $golonganId => $slotPorsi) {
                $jumlahPorsi = (float) ($slotPorsi[$index] ?? 0);

                if ($jumlahPorsi <= 0) {
                    continue;
                }

                $bahanIds = $daftarUmum
                    ->filter(fn ($bmu) => $bmu->bahan && (int) $bmu->bahan->golongan_id === (int) $golonganId)
                    ->filter(fn ($bmu) => $bmu->bahan->cocokUntukWaktu($waktuMakanId))
                    ->filter(fn ($bmu) => $bmu->bahan->cocokUntukModifikasiDiet($pasienModifikasiDietIds))
                    ->pluck('bahan_id')
                    ->values()
                    ->all();

                if (!empty($bahanIds)) {
                    $bahanPilihan[$index][$golonganId] = $bahanIds;
                }
            }
        }

        if (!empty($bahanPilihan)) {
            $this->update(['bahan_pilihan' => $bahanPilihan]);
        }
    }

    /**
     * Hitung rekap aktual (energi/protein/lemak/karbo total & per slot)
     * berdasarkan porsi tersimpan dan nilai gizi golongan saat ini.
     */
    public function hitungAktual(): array
    {
        $golongans = Golongan::query()->orderBy('urutan')->get()->keyBy('id');
        $slots = $this->slots ?? [];
        $porsi = $this->porsi ?? [];

        $perSlot = [];
        foreach ($slots as $index => $slot) {
            $perSlot[$index] = [
                'energi' => 0.0,
                'protein' => 0.0,
                'lemak' => 0.0,
                'karbo' => 0.0,
            ];
        }

        $totalEnergi = 0.0;
        $totalProtein = 0.0;
        $totalLemak = 0.0;
        $totalKarbo = 0.0;

        $perGolongan = [];

        foreach ($porsi as $golonganId => $slotPorsi) {
            $golongan = $golongans->get((int) $golonganId);

            if (!$golongan) {
                continue;
            }

            $totalPorsiGolongan = 0.0;

            foreach ($slotPorsi as $slotIndex => $jumlah) {
                $jumlah = (float) $jumlah;

                if ($jumlah <= 0) {
                    continue;
                }

                $totalPorsiGolongan += $jumlah;

                $energi = $jumlah * $golongan->energi;
                $protein = $jumlah * $golongan->protein;
                $lemak = $jumlah * $golongan->lemak;
                $karbo = $jumlah * $golongan->karbo;

                $totalEnergi += $energi;
                $totalProtein += $protein;
                $totalLemak += $lemak;
                $totalKarbo += $karbo;

                if (isset($perSlot[$slotIndex])) {
                    $perSlot[$slotIndex]['energi'] += $energi;
                    $perSlot[$slotIndex]['protein'] += $protein;
                    $perSlot[$slotIndex]['lemak'] += $lemak;
                    $perSlot[$slotIndex]['karbo'] += $karbo;
                }
            }

            if ($totalPorsiGolongan > 0) {
                $perGolongan[$golonganId] = [
                    'golongan' => $golongan,
                    'total_porsi' => $totalPorsiGolongan,
                    'energi' => $totalPorsiGolongan * $golongan->energi,
                    'protein' => $totalPorsiGolongan * $golongan->protein,
                    'lemak' => $totalPorsiGolongan * $golongan->lemak,
                    'karbo' => $totalPorsiGolongan * $golongan->karbo,
                ];
            }
        }

        // %Protein & %Lemak dihitung dari energi TOTAL aktual (bukan energi hasil
        // konversi makro), lalu %Karbo diambil sebagai sisa — mengikuti konvensi
        // worksheet Excel dokter agar ketiganya selalu berjumlah tepat 100%.
        $persenProtein = 0;
        $persenLemak = 0;
        $persenKarbo = 0;

        if ($totalEnergi > 0) {
            $persenProtein = (int) round($totalProtein * 4 / $totalEnergi * 100);
            $persenLemak = (int) round($totalLemak * 9 / $totalEnergi * 100);
            $persenKarbo = 100 - $persenProtein - $persenLemak;
        }

        return [
            'total' => [
                'energi' => round($totalEnergi, 1),
                'protein' => round($totalProtein, 1),
                'lemak' => round($totalLemak, 1),
                'karbo' => round($totalKarbo, 1),
            ],
            'persen_makro' => [
                'protein' => $persenProtein,
                'lemak' => $persenLemak,
                'karbo' => $persenKarbo,
            ],
            'per_slot' => $perSlot,
            'per_golongan' => $perGolongan,
        ];
    }
}
