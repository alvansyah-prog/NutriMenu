<?php

namespace App\Http\Controllers;

use App\Models\Golongan;
use App\Models\TemplatePorsi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TemplatePorsiController extends Controller
{
    public function index(): View
    {
        $templates = TemplatePorsi::query()->orderBy('urutan')->get();
        $golongans = Golongan::query()->where('aktif', true)->orderBy('urutan')->get();

        return view('template-porsi.index', compact('templates', 'golongans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        TemplatePorsi::create($data);

        return back()->with('success', 'Template Porsi berhasil ditambahkan.');
    }

    /**
     * Tambah banyak Template Porsi sekaligus dalam satu submit — supaya
     * nutrisionis bisa cepat memasukkan satu seri kalori standar (mis. dari
     * tabel Kemenkes/buku diet) tanpa buka modal tambah satu-satu berkali-kali.
     * Baris dengan nama kosong dilewati (dianggap baris kosong yang tidak diisi).
     */
    public function bulkStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rows' => ['required', 'array', 'min:1'],
            'rows.*.nama' => ['nullable', 'string', 'max:255'],
            'rows.*.kalori_acuan' => ['nullable', 'integer', 'min:0'],
            'rows.*.protein_acuan' => ['nullable', 'numeric', 'min:0'],
            'rows.*.kategori' => ['nullable', 'string', 'max:100'],
            'rows.*.porsi' => ['nullable', 'array'],
            'rows.*.porsi.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        $urutan = (int) (TemplatePorsi::max('urutan') ?? 0);
        $dibuat = 0;

        foreach ($validated['rows'] as $row) {
            if (trim($row['nama'] ?? '') === '') {
                continue;
            }

            $porsiPerGolongan = [];
            foreach ($row['porsi'] ?? [] as $golonganId => $jumlah) {
                if ($jumlah !== null && $jumlah !== '' && (float) $jumlah > 0) {
                    $porsiPerGolongan[(int) $golonganId] = (float) $jumlah;
                }
            }

            $urutan++;
            TemplatePorsi::create([
                'nama' => $row['nama'],
                'kalori_acuan' => $row['kalori_acuan'] ?? null,
                'protein_acuan' => $row['protein_acuan'] ?? null,
                'kategori' => $row['kategori'] ?? null,
                'porsi_per_golongan' => $porsiPerGolongan,
                'urutan' => $urutan,
                'aktif' => true,
            ]);
            $dibuat++;
        }

        return back()->with('success', "{$dibuat} template porsi berhasil ditambahkan sekaligus.");
    }

    public function update(Request $request, TemplatePorsi $templatePorsi): RedirectResponse
    {
        $data = $this->validated($request);

        $templatePorsi->update($data);

        return back()->with('success', 'Template Porsi berhasil diperbarui.');
    }

    public function destroy(TemplatePorsi $templatePorsi): RedirectResponse
    {
        $templatePorsi->delete();

        return back()->with('success', 'Template Porsi berhasil dihapus.');
    }

    public function toggle(TemplatePorsi $templatePorsi): RedirectResponse
    {
        $templatePorsi->update(['aktif' => !$templatePorsi->aktif]);

        return back()->with('success', 'Status aktif diperbarui.');
    }

    protected function validated(Request $request): array
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kalori_acuan' => ['nullable', 'integer', 'min:0'],
            'protein_acuan' => ['nullable', 'numeric', 'min:0'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'urutan' => ['nullable', 'integer'],
            'porsi' => ['nullable', 'array'],
            'porsi.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        $porsiPerGolongan = [];
        foreach ($validated['porsi'] ?? [] as $golonganId => $jumlah) {
            if ($jumlah !== null && $jumlah !== '' && (float) $jumlah > 0) {
                $porsiPerGolongan[(int) $golonganId] = (float) $jumlah;
            }
        }

        return [
            'nama' => $validated['nama'],
            'kalori_acuan' => $validated['kalori_acuan'] ?? null,
            'protein_acuan' => $validated['protein_acuan'] ?? null,
            'kategori' => $validated['kategori'] ?? null,
            'porsi_per_golongan' => $porsiPerGolongan,
            'urutan' => $validated['urutan'] ?? 0,
            'aktif' => $request->boolean('aktif'),
        ];
    }
}
