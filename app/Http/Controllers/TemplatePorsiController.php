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
