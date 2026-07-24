<?php

namespace App\Http\Controllers;

use App\Models\BmiKategori;
use App\Models\KategoriDiagnosisGizi;
use App\Models\ModifikasiDiet;
use App\Models\Pasien;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PasienController extends Controller
{
    public function index(): View
    {
        $pasiens = Pasien::query()->with(['kategoriDiagnosisGizis', 'modifikasiDiets'])->latest()->get();
        $bmiKategoris = BmiKategori::urutTerurut();
        $kategoriDiagnosisGizis = KategoriDiagnosisGizi::query()->where('aktif', true)->orderBy('urutan')->get();
        $modifikasiDiets = ModifikasiDiet::query()->where('aktif', true)->orderBy('urutan')->get();

        return view('pasien.index', compact('pasiens', 'bmiKategoris', 'kategoriDiagnosisGizis', 'modifikasiDiets'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $pasien = Pasien::create($data);
        $pasien->kategoriDiagnosisGizis()->sync($request->input('kategori_diagnosis_gizi_ids', []));
        $pasien->modifikasiDiets()->sync($request->input('modifikasi_diet_ids', []));

        return back()->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function update(Request $request, Pasien $pasien): RedirectResponse
    {
        $data = $this->validated($request);

        $pasien->update($data);
        $pasien->kategoriDiagnosisGizis()->sync($request->input('kategori_diagnosis_gizi_ids', []));
        $pasien->modifikasiDiets()->sync($request->input('modifikasi_diet_ids', []));

        return back()->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Pasien $pasien): RedirectResponse
    {
        $pasien->delete();

        return back()->with('success', 'Data pasien berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'usia' => ['required', 'integer', 'min:0', 'max:150'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'bb' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'tb' => ['nullable', 'numeric', 'min:0', 'max:300'],
            'diagnosis' => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string'],
            'kategori_diagnosis_gizi_ids' => ['nullable', 'array'],
            'kategori_diagnosis_gizi_ids.*' => ['integer', 'exists:kategori_diagnosis_gizis,id'],
            'modifikasi_diet_ids' => ['nullable', 'array'],
            'modifikasi_diet_ids.*' => ['integer', 'exists:modifikasi_diets,id'],
        ]);

        // Relasi many-to-many disimpan terpisah lewat sync() di store()/update(),
        // bukan kolom asli tabel pasiens — jangan ikut dikirim ke Pasien::create()/update().
        unset($validated['kategori_diagnosis_gizi_ids'], $validated['modifikasi_diet_ids']);

        return $validated;
    }
}
