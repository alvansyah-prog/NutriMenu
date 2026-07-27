<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\FoodRecall;
use App\Models\Pasien;
use App\Models\Perencanaan;
use App\Models\TkpiMakanan;
use App\Models\WaktuMakan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FoodRecallController extends Controller
{
    public function index(): View
    {
        $foodRecalls = FoodRecall::query()->with('pasien')->orderByDesc('tanggal')->orderByDesc('id')->get();

        return view('food-recall.index', compact('foodRecalls'));
    }

    public function create(): View
    {
        $pasiens = Pasien::query()->orderBy('nama')->get(['id', 'nama', 'usia', 'jenis_kelamin']);

        $bahans = Bahan::query()->where('aktif', true)->with('golongan')->orderBy('urutan')->get()
            ->filter(fn (Bahan $b) => $b->golongan && $b->golongan->aktif)
            ->map(fn (Bahan $b) => [
                'id' => $b->id,
                'nama' => $b->nama,
                'golongan_label' => $b->golongan->nama_lengkap,
                'gram' => $b->gram,
                'urt_jumlah' => $b->urt_jumlah,
                'urt_satuan' => $b->urt_satuan,
                'energi' => $b->golongan->energi,
                'protein' => $b->golongan->protein,
                'lemak' => $b->golongan->lemak,
                'karbo' => $b->golongan->karbo,
            ])->values();

        $waktuMakans = WaktuMakan::query()->where('aktif', true)->orderBy('urutan')->get(['id', 'nama']);

        $perencanaans = Perencanaan::query()->orderByDesc('tanggal')->get(
            ['id', 'pasien_id', 'tanggal', 'kalori', 'protein', 'lemak', 'karbo']
        )->map(fn (Perencanaan $p) => [
            'id' => $p->id,
            'pasien_id' => $p->pasien_id,
            'tanggal' => $p->tanggal->format('d M Y'),
            'kalori' => $p->kalori,
            'protein' => $p->protein,
            'lemak' => $p->lemak,
            'karbo' => $p->karbo,
        ]);

        // Daftar TKPI TIDAK dibatasi waktu makan/kurasi seperti bahan Perencanaan
        // — Food Recall mencatat asupan NYATA pasien, jadi seluruh database
        // gizi lengkap boleh dipilih (lihat catatan pemisahan konsep di
        // PerencanaanController). Masih akan kosong sampai data TKPI diimpor.
        $tkpiMakanans = TkpiMakanan::query()->where('aktif', true)->orderBy('nama')->get(
            ['id', 'kode', 'nama', 'kategori', 'energi_kkal', 'protein_g', 'lemak_g', 'karbohidrat_g']
        );

        $bootstrap = [
            'pasiens' => $pasiens,
            'bahans' => $bahans,
            'tkpiMakanans' => $tkpiMakanans,
            'waktuMakans' => $waktuMakans,
            'perencanaans' => $perencanaans,
            'today' => now()->format('Y-m-d'),
            'storeUrl' => route('food-recall.store'),
        ];

        return view('food-recall.create', compact('bootstrap'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'pasien_id' => ['required', 'integer', 'exists:pasiens,id'],
            'perencanaan_id' => ['nullable', 'integer', 'exists:perencanaans,id'],
            'tanggal' => ['required', 'date'],
            'kalori_target' => ['nullable', 'numeric', 'min:0'],
            'protein_target' => ['nullable', 'numeric', 'min:0'],
            'lemak_target' => ['nullable', 'numeric', 'min:0'],
            'karbo_target' => ['nullable', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.bahan_id' => ['nullable', 'integer', 'exists:bahans,id', 'required_without_all:items.*.tkpi_makanan_id,items.*.nama_manual'],
            'items.*.tkpi_makanan_id' => ['nullable', 'integer', 'exists:tkpi_makanans,id', 'required_without_all:items.*.bahan_id,items.*.nama_manual'],
            'items.*.nama_manual' => ['nullable', 'string', 'max:255', 'required_without_all:items.*.bahan_id,items.*.tkpi_makanan_id'],
            'items.*.energi_manual' => ['nullable', 'numeric', 'min:0'],
            'items.*.protein_manual' => ['nullable', 'numeric', 'min:0'],
            'items.*.lemak_manual' => ['nullable', 'numeric', 'min:0'],
            'items.*.karbo_manual' => ['nullable', 'numeric', 'min:0'],
            'items.*.waktu_makan_id' => ['nullable', 'integer'],
            'items.*.gram_dimakan' => ['required', 'numeric', 'min:0.1'],
        ]);

        $foodRecall = FoodRecall::create([
            'pasien_id' => $data['pasien_id'],
            'perencanaan_id' => $data['perencanaan_id'] ?? null,
            'tanggal' => $data['tanggal'],
            'kalori_target' => $data['kalori_target'] ?? null,
            'protein_target' => $data['protein_target'] ?? null,
            'lemak_target' => $data['lemak_target'] ?? null,
            'karbo_target' => $data['karbo_target'] ?? null,
            'catatan' => $data['catatan'] ?? null,
        ]);

        foreach ($data['items'] as $index => $item) {
            $foodRecall->items()->create([
                'bahan_id' => $item['bahan_id'] ?? null,
                'tkpi_makanan_id' => $item['tkpi_makanan_id'] ?? null,
                'waktu_makan_id' => $item['waktu_makan_id'] ?? null,
                'gram_dimakan' => $item['gram_dimakan'],
                'nama_manual' => $item['nama_manual'] ?? null,
                'energi_manual' => $item['energi_manual'] ?? null,
                'protein_manual' => $item['protein_manual'] ?? null,
                'lemak_manual' => $item['lemak_manual'] ?? null,
                'karbo_manual' => $item['karbo_manual'] ?? null,
                'urutan' => $index,
            ]);
        }

        $request->session()->flash('success', 'Food Recall berhasil disimpan.');

        return response()->json([
            'redirect' => route('food-recall.show', $foodRecall),
        ]);
    }

    public function show(FoodRecall $foodRecall): View
    {
        $foodRecall->load('pasien', 'perencanaan');
        $aktual = $foodRecall->hitungAktual();

        return view('food-recall.show', compact('foodRecall', 'aktual'));
    }

    public function destroy(FoodRecall $foodRecall): RedirectResponse
    {
        $foodRecall->delete();

        return redirect()->route('food-recall.index')->with('success', 'Food recall berhasil dihapus.');
    }
}
