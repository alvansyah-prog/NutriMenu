<?php

namespace App\Http\Controllers;

use App\Models\BmiKategori;
use App\Models\Pasien;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PasienController extends Controller
{
    public function index(): View
    {
        $pasiens = Pasien::query()->latest()->get();
        $bmiKategoris = BmiKategori::urutTerurut();

        return view('pasien.index', compact('pasiens', 'bmiKategoris'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        Pasien::create($data);

        return back()->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function update(Request $request, Pasien $pasien): RedirectResponse
    {
        $data = $this->validated($request);

        $pasien->update($data);

        return back()->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Pasien $pasien): RedirectResponse
    {
        $pasien->delete();

        return back()->with('success', 'Data pasien berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'usia' => ['required', 'integer', 'min:0', 'max:150'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'bb' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'tb' => ['nullable', 'numeric', 'min:0', 'max:300'],
            'diagnosis' => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string'],
        ]);
    }
}
