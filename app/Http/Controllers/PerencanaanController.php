<?php

namespace App\Http\Controllers;

use App\Models\Edukasi;
use App\Models\FaktorStres;
use App\Models\Golongan;
use App\Models\KategoriDiagnosisGizi;
use App\Models\LokasiPraktik;
use App\Models\ModifikasiDiet;
use App\Models\Pasien;
use App\Models\Pengaturan;
use App\Models\Perencanaan;
use App\Models\Bahan;
use App\Models\StandarKalori;
use App\Models\TemplatePorsi;
use App\Models\WaktuMakan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerencanaanController extends Controller
{
    public function create(Request $request): View
    {
        $prefill = null;
        if ($request->filled('from')) {
            $sumber = Perencanaan::query()->find($request->integer('from'));
            if ($sumber) {
                $prefill = $this->prefillDari($sumber);
            }
        }

        $bootstrap = $this->bootstrapWizard($request, $prefill);
        $bootstrap['storeUrl'] = route('perencanaan.store');
        $bootstrap['storeMethod'] = 'POST';

        return view('perencanaan.wizard', compact('bootstrap'));
    }

    /**
     * Buka kembali wizard langkah 1-3 untuk perencanaan yang SUDAH tersimpan
     * (dari Riwayat), supaya kalori/pembagian/distribusi porsi bisa direvisi
     * meski sudah pernah dicetak — simpan akan menimpa record yang sama
     * lewat updateKebutuhan(), bukan membuat perencanaan baru.
     */
    public function edit(Request $request, Perencanaan $perencanaan): View
    {
        $bootstrap = $this->bootstrapWizard($request, $this->prefillDari($perencanaan));
        $bootstrap['preselectPasienId'] = $perencanaan->pasien_id;
        $bootstrap['today'] = $perencanaan->tanggal->format('Y-m-d');
        $bootstrap['storeUrl'] = route('perencanaan.update-kebutuhan', $perencanaan);
        $bootstrap['storeMethod'] = 'PATCH';

        return view('perencanaan.wizard', compact('bootstrap'));
    }

    private function prefillDari(Perencanaan $sumber): array
    {
        return [
            'pasien_id' => $sumber->pasien_id,
            'kalori' => $sumber->kalori,
            'protein' => $sumber->protein,
            'lemak' => $sumber->lemak,
            'karbo' => $sumber->karbo,
            'bb_acuan_manual' => $sumber->bb_acuan_manual,
            'bb_acuan_sumber' => $sumber->bb_acuan_sumber,
            'energi_manual_kkal_per_kgbb' => $sumber->energi_manual_kkal_per_kgbb,
            'energi_sumber' => $sumber->energi_sumber,
            'energi_metode' => $sumber->energi_metode,
            'protein_sumber' => $sumber->protein_sumber,
            'protein_manual_g_per_kgbb' => $sumber->protein_manual_g_per_kgbb,
            'protein_manual_bb_basis' => $sumber->protein_manual_bb_basis,
            'macro_priority' => $sumber->macro_priority,
            'cairan' => $sumber->cairan,
            'slots' => $sumber->slots,
            'porsi' => $sumber->porsi,
        ];
    }

    private function bootstrapWizard(Request $request, ?array $prefill): array
    {
        $pasiens = Pasien::query()->with(['kategoriDiagnosisGizis', 'modifikasiDiets'])->orderBy('nama')->get()->map(function (Pasien $p) {
            return [
                'id' => $p->id,
                'nama' => $p->nama,
                'usia' => $p->usia,
                'jenis_kelamin' => $p->jenis_kelamin,
                'bb' => $p->bb,
                'tb' => $p->tb,
                'bmi' => $p->bmi,
                'bmi_kategori' => $p->bmi_kategori,
                'bb_ideal' => $p->bb_ideal,
                'bb_adjusted' => $p->bb_adjusted,
                'energi_basal' => $p->energi_basal,
                'kategori_diagnosis_gizi_ids' => $p->kategoriDiagnosisGizis->pluck('id'),
                'modifikasi_diet_ids' => $p->modifikasiDiets->pluck('id'),
            ];
        });

        $standarKaloris = StandarKalori::query()->where('aktif', true)->orderBy('urutan')->get(
            ['id', 'nama', 'kalori', 'protein', 'lemak', 'karbo']
        );

        $waktuMakans = WaktuMakan::query()->where('aktif', true)->orderBy('urutan')->get(
            ['id', 'nama', 'jam', 'persen_default']
        );

        $golongans = Golongan::query()->where('aktif', true)->orderBy('urutan')->get(
            ['id', 'nama', 'sub', 'label_output', 'energi', 'protein', 'lemak', 'karbo']
        );

        $templatePorsis = TemplatePorsi::query()->where('aktif', true)->orderBy('urutan')->get(
            ['id', 'nama', 'kalori_acuan', 'protein_acuan', 'kategori', 'porsi_per_golongan']
        );

        $kategoriDiagnosisGizis = KategoriDiagnosisGizi::query()->where('aktif', true)->orderBy('urutan')->get(
            ['id', 'kelompok', 'nama', 'basis_bb', 'energi_kkal_per_kgbb_min', 'energi_kkal_per_kgbb_max',
                'protein_min', 'protein_default', 'protein_max', 'lemak_persen_min', 'lemak_persen_max',
                'karbo_persen_min', 'karbo_persen_max', 'serat_g_per_hari_min', 'serat_g_per_hari_max',
                'cairan_ml_per_kgbb_min', 'cairan_ml_per_kgbb_max', 'diet_dasar', 'rujukan', 'catatan']
        );

        $faktorStres = FaktorStres::query()->where('aktif', true)->orderBy('urutan')->get(
            ['id', 'nama', 'nilai']
        );

        $modifikasiDiets = ModifikasiDiet::query()->where('aktif', true)->orderBy('urutan')->get(
            ['id', 'nama', 'makanan_pokok', 'protein_hewani', 'protein_nabati', 'sayuran', 'buah', 'lemak', 'keterangan']
        );

        return [
            'pasiens' => $pasiens,
            'standarKaloris' => $standarKaloris,
            'waktuMakans' => $waktuMakans,
            'golongans' => $golongans,
            'templatePorsis' => $templatePorsis,
            'kategoriDiagnosisGizis' => $kategoriDiagnosisGizis,
            'faktorStres' => $faktorStres,
            'modifikasiDiets' => $modifikasiDiets,
            'cairanDefault' => Pengaturan::get('cairan_default', '1,5-2 liter/hari'),
            'today' => now()->format('Y-m-d'),
            'preselectPasienId' => $request->filled('pasien_id') ? $request->integer('pasien_id') : null,
            'prefill' => $prefill,
        ];
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'pasien_id' => ['required', 'integer', 'exists:pasiens,id'],
            'tanggal' => ['required', 'date'],
            'kalori' => ['required', 'numeric', 'min:0'],
            'protein' => ['required', 'numeric', 'min:0'],
            'lemak' => ['required', 'numeric', 'min:0'],
            'karbo' => ['required', 'numeric', 'min:0'],
            'bb_acuan_manual' => ['nullable', 'numeric', 'min:0'],
            'bb_acuan_sumber' => ['nullable', 'in:otomatis,manual'],
            'energi_manual_kkal_per_kgbb' => ['nullable', 'numeric', 'min:0'],
            'energi_sumber' => ['nullable', 'in:otomatis,manual'],
            'energi_metode' => ['nullable', 'in:standar,manual_kkal_kgbb,basal_stres,diagnosis'],
            'protein_sumber' => ['nullable', 'in:otomatis,manual,manual_gkgbb'],
            'protein_manual_g_per_kgbb' => ['nullable', 'numeric', 'min:0'],
            'protein_manual_bb_basis' => ['nullable', 'in:aktual,ideal,adjusted'],
            'macro_priority' => ['nullable', 'in:lemak,karbo'],
            'cairan' => ['nullable', 'string', 'max:255'],
            'slots' => ['required', 'array', 'min:1'],
            'slots.*.waktu_makan_id' => ['nullable', 'integer'],
            'slots.*.nama' => ['required', 'string'],
            'slots.*.jam' => ['nullable', 'string'],
            'slots.*.persen' => ['required', 'numeric', 'min:0'],
            'porsi' => ['required', 'array'],
        ]);

        $perencanaan = Perencanaan::create($data);
        $perencanaan->load('pasien.modifikasiDiets');
        $perencanaan->seedBahanPilihanDariMasterUmum();

        $request->session()->flash('success', 'Perencanaan berhasil disimpan.');

        return response()->json([
            'redirect' => route('perencanaan.show', $perencanaan),
        ]);
    }

    /**
     * Simpan revisi langkah 1-3 (Kebutuhan Gizi/Pembagian Kalori/Distribusi
     * Porsi) ke perencanaan yang SUDAH ada (dibuka lewat edit(), biasanya
     * dari Riwayat) — menimpa record yang sama, bukan bikin baru. bahan_pilihan
     * & bahan_porsi SENGAJA tidak disentuh di sini supaya pilihan bahan yang
     * sudah diisi manual dokter di halaman Hasil Perencanaan tetap ada;
     * kombinasi slot+golongan yang porsinya jadi 0 otomatis tidak tampil lagi
     * (lihat PerencanaanController::show()), tanpa perlu dibersihkan manual.
     */
    public function updateKebutuhan(Request $request, Perencanaan $perencanaan): JsonResponse
    {
        $data = $request->validate([
            'pasien_id' => ['required', 'integer', 'exists:pasiens,id'],
            'tanggal' => ['required', 'date'],
            'kalori' => ['required', 'numeric', 'min:0'],
            'protein' => ['required', 'numeric', 'min:0'],
            'lemak' => ['required', 'numeric', 'min:0'],
            'karbo' => ['required', 'numeric', 'min:0'],
            'bb_acuan_manual' => ['nullable', 'numeric', 'min:0'],
            'bb_acuan_sumber' => ['nullable', 'in:otomatis,manual'],
            'energi_manual_kkal_per_kgbb' => ['nullable', 'numeric', 'min:0'],
            'energi_sumber' => ['nullable', 'in:otomatis,manual'],
            'energi_metode' => ['nullable', 'in:standar,manual_kkal_kgbb,basal_stres,diagnosis'],
            'protein_sumber' => ['nullable', 'in:otomatis,manual,manual_gkgbb'],
            'protein_manual_g_per_kgbb' => ['nullable', 'numeric', 'min:0'],
            'protein_manual_bb_basis' => ['nullable', 'in:aktual,ideal,adjusted'],
            'macro_priority' => ['nullable', 'in:lemak,karbo'],
            'cairan' => ['nullable', 'string', 'max:255'],
            'slots' => ['required', 'array', 'min:1'],
            'slots.*.waktu_makan_id' => ['nullable', 'integer'],
            'slots.*.nama' => ['required', 'string'],
            'slots.*.jam' => ['nullable', 'string'],
            'slots.*.persen' => ['required', 'numeric', 'min:0'],
            'porsi' => ['required', 'array'],
        ]);

        $perencanaan->update($data);

        $request->session()->flash('success', 'Perencanaan berhasil diperbarui.');

        return response()->json([
            'redirect' => route('perencanaan.show', $perencanaan),
        ]);
    }

    public function show(Perencanaan $perencanaan): View
    {
        $perencanaan->load(['pasien.modifikasiDiets']);
        $aktual = $perencanaan->hitungAktual();

        $edukasiGrouped = Edukasi::query()->where('aktif', true)->orderBy('urutan')->get()->groupBy('kelompok');
        $edukasiTerpilih = $perencanaan->edukasi_ids ?? [];

        $pasienModifikasiDietIds = $perencanaan->pasien->modifikasiDiets->pluck('id')->all();

        $golongans = Golongan::query()
            ->where('aktif', true)
            ->orderBy('urutan')
            ->with(['bahans' => fn ($q) => $q->where('aktif', true)->orderBy('urutan')])
            ->get();

        $waktuMakans = WaktuMakan::query()->get()->keyBy('id');

        // Susun daftar bahan yang boleh dipilih PER WAKTU MAKAN (bukan per
        // golongan saja) — cuma untuk kombinasi slot+golongan yang porsinya
        // benar-benar > 0, dan sudah tersaring waktu makan & Modifikasi Diet.
        // Slot bertipe "selingan" ditandai tersendiri (tipeSlot) supaya di
        // tampilan bisa dirender sebagai satu daftar rata tanpa header
        // Golongan — dokter tetap memilih satu-satu bahan per pasien lewat
        // checkbox yang sama (bahan_pilihan), cuma tampilannya yang beda.
        $bahanPerSlot = [];
        foreach ($perencanaan->slots as $index => $slot) {
            $waktuMakanId = $slot['waktu_makan_id'] ?? null;
            $tipeSlot = ($waktuMakanId ? $waktuMakans->get($waktuMakanId)?->tipe : null) ?? 'utama';
            $golonganDiSlot = [];

            foreach ($golongans as $golongan) {
                $jumlahPorsi = (float) ($perencanaan->porsi[$golongan->id][$index] ?? 0);
                if ($jumlahPorsi <= 0) {
                    continue;
                }

                $bahansEligible = $golongan->bahans
                    ->filter(fn ($b) => $b->cocokUntukWaktu($waktuMakanId))
                    ->filter(fn ($b) => $b->cocokUntukModifikasiDiet($pasienModifikasiDietIds))
                    ->values();

                $golonganDiSlot[] = ['golongan' => $golongan, 'bahans' => $bahansEligible, 'porsi' => $jumlahPorsi];
            }

            if (!empty($golonganDiSlot)) {
                $bahanPerSlot[$index] = ['slot' => $slot, 'tipe' => $tipeSlot, 'golongans' => $golonganDiSlot];
            }
        }

        $bahanPilihan = $perencanaan->bahan_pilihan ?? [];
        $bahanPorsi = $perencanaan->bahan_porsi ?? [];

        return view('perencanaan.show', compact(
            'perencanaan', 'aktual', 'edukasiGrouped', 'edukasiTerpilih', 'bahanPerSlot', 'bahanPilihan', 'bahanPorsi', 'golongans'
        ));
    }

    /**
     * "Cari bahan lain" — nutrisionis pilih 1 bahan dari database Bahan/DBKM
     * (di luar yang sudah muncul di checklist normal) untuk langsung
     * dicentang di golongannya sendiri, untuk slot waktu makan ini. Berguna
     * kalau bahan itu tersaring dari checklist normal (mis. dibatasi hanya
     * waktu utama, tapi nutrisionis mau tetap pakai untuk pasien ini).
     */
    public function tambahBahanLain(Request $request, Perencanaan $perencanaan): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'slot_index' => ['required', 'integer', 'min:0'],
            'bahan_id' => ['required', 'integer', 'exists:bahans,id'],
        ]);

        $bahan = Bahan::query()->with('golongan')->findOrFail($data['bahan_id']);
        $golongan = $bahan->golongan;

        $bahanPilihan = $perencanaan->bahan_pilihan ?? [];
        $terpilih = $bahanPilihan[$data['slot_index']][$golongan->id] ?? [];
        $sudahAda = in_array($bahan->id, $terpilih);
        if (! $sudahAda) {
            $terpilih[] = $bahan->id;
        }
        $bahanPilihan[$data['slot_index']][$golongan->id] = $terpilih;

        $perencanaan->update(['bahan_pilihan' => $bahanPilihan]);

        // Dipanggil lewat fetch() dari show.blade.php (bukan submit form biasa)
        // supaya checklist bahan yang sedang diketik/dicentang di form besar
        // TIDAK ikut hilang gara-gara reload halaman penuh — lihat catatan di
        // submitTambahBahan() pada view.
        if ($request->wantsJson()) {
            return response()->json([
                'slot_index' => (int) $data['slot_index'],
                'sudah_ada' => $sudahAda,
                'bahan' => [
                    'id' => $bahan->id,
                    'nama' => $bahan->nama,
                    'natrium_mg' => $bahan->natrium_mg,
                    'kalium_mg' => $bahan->kalium_mg,
                ],
                'golongan' => [
                    'id' => $golongan->id,
                    'nama' => $golongan->nama_lengkap,
                    'energi' => $golongan->energi,
                    'protein' => $golongan->protein,
                    'lemak' => $golongan->lemak,
                    'karbo' => $golongan->karbo,
                ],
            ]);
        }

        return redirect()->route('perencanaan.show', $perencanaan)
            ->with('success', "\"{$bahan->nama}\" ditambahkan ke {$golongan->nama} dan tercentang untuk waktu makan ini.");
    }

    public function update(Request $request, Perencanaan $perencanaan): RedirectResponse
    {
        $data = $request->validate([
            'catatan' => ['nullable', 'string'],
            'edukasi_ids' => ['nullable', 'array'],
            'edukasi_ids.*' => ['integer'],
            'bahan_pilihan' => ['nullable', 'array'],
            'bahan_pilihan.*' => ['array'],
            'bahan_pilihan.*.*' => ['array'],
            'bahan_pilihan.*.*.*' => ['integer', 'exists:bahans,id'],
            // Kombinasi bahan (opsional) — {slot: {golongan_id: {bahan_id: porsi}}}.
            // Kalau kosong utk suatu golongan+slot, tetap mode "pilih salah satu"
            // seperti sebelumnya (lihat Perencanaan::bahanPorsiUntuk()).
            'bahan_porsi' => ['nullable', 'array'],
            'bahan_porsi.*' => ['array'],
            'bahan_porsi.*.*' => ['array'],
            'bahan_porsi.*.*.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        $perencanaan->update([
            'catatan' => $data['catatan'] ?? null,
            'edukasi_ids' => $data['edukasi_ids'] ?? [],
            'bahan_pilihan' => $data['bahan_pilihan'] ?? [],
            'bahan_porsi' => $data['bahan_porsi'] ?? [],
        ]);

        return back()->with('success', 'Perencanaan berhasil disimpan.');
    }

    public function cetak(Perencanaan $perencanaan): View
    {
        $perencanaan->load(['pasien.modifikasiDiets']);
        $aktual = $perencanaan->hitungAktual();
        $pasienModifikasiDietIds = $perencanaan->pasien->modifikasiDiets->pluck('id')->all();

        $golongans = Golongan::query()->where('aktif', true)->with(['bahans' => function ($q) {
            $q->where('aktif', true)->orderBy('urutan');
        }])->orderBy('urutan')->get()->keyBy('id');

        $edukasiTerpilih = Edukasi::query()->whereIn('id', $perencanaan->edukasi_ids ?? [])->orderBy('urutan')->get();

        $lokasiPraktiks = LokasiPraktik::query()->where('aktif', true)->orderBy('urutan')->get();

        $waktuMakans = WaktuMakan::query()->get()->keyBy('id');

        $dokter = [
            'nama' => Pengaturan::get('nama_dokter', ''),
            'gelar_sub' => Pengaturan::get('gelar_sub', ''),
        ];

        return view('perencanaan.cetak', compact(
            'perencanaan', 'aktual', 'golongans', 'edukasiTerpilih', 'lokasiPraktiks', 'waktuMakans', 'dokter',
            'pasienModifikasiDietIds'
        ));
    }

    /**
     * Simpan/hapus override teks manual satu baris kategori di halaman cetak
     * (dokter mengetik ulang langsung di tempat, lihat catatan migration
     * teks_override). Teks kosong berarti "hapus override", baris itu balik
     * ditampilkan otomatis dari bahan_pilihan/bahan_porsi seperti semula.
     */
    public function updateTeksOverride(Request $request, Perencanaan $perencanaan): JsonResponse
    {
        $data = $request->validate([
            'slot_index' => ['required', 'integer', 'min:0'],
            'key' => ['required', 'string', 'max:50'],
            'teks' => ['nullable', 'string', 'max:2000'],
        ]);

        $override = $perencanaan->teks_override ?? [];
        $teks = trim((string) ($data['teks'] ?? ''));

        if ($teks === '') {
            unset($override[$data['slot_index']][$data['key']]);
        } else {
            $override[$data['slot_index']][$data['key']] = $teks;
        }

        $perencanaan->update(['teks_override' => $override]);

        return response()->json(['ok' => true]);
    }

    public function destroy(Perencanaan $perencanaan): RedirectResponse
    {
        $perencanaan->delete();

        return redirect()->route('riwayat.index')->with('success', 'Perencanaan berhasil dihapus.');
    }

    public function riwayat(): View
    {
        $perencanaans = Perencanaan::query()->with('pasien')->orderByDesc('tanggal')->orderByDesc('id')->get();

        return view('perencanaan.riwayat', compact('perencanaans'));
    }
}
