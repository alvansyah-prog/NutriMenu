<?php

namespace App\Http\Controllers;

use App\Models\BmiKategori;
use App\Models\LokasiPraktik;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(): View
    {
        $pengaturan = [
            'nama_dokter' => Pengaturan::get('nama_dokter', ''),
            'gelar_sub' => Pengaturan::get('gelar_sub', ''),
            'cairan_default' => Pengaturan::get('cairan_default', ''),
            'natrium_maks_mg' => Pengaturan::get('natrium_maks_mg', ''),
            'kalium_min_mg' => Pengaturan::get('kalium_min_mg', ''),
            'kalium_maks_mg' => Pengaturan::get('kalium_maks_mg', ''),
            'kolesterol_maks_mg' => Pengaturan::get('kolesterol_maks_mg', ''),
        ];

        $lokasiPraktiks = LokasiPraktik::query()->orderBy('urutan')->get();
        $bmiKategoris = BmiKategori::urutTerurut();

        return view('pengaturan.index', compact('pengaturan', 'lokasiPraktiks', 'bmiKategoris'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_dokter' => ['required', 'string', 'max:255'],
            'gelar_sub' => ['nullable', 'string', 'max:255'],
            'cairan_default' => ['nullable', 'string', 'max:255'],
            'natrium_maks_mg' => ['nullable', 'numeric', 'min:0'],
            'kalium_min_mg' => ['nullable', 'numeric', 'min:0'],
            'kalium_maks_mg' => ['nullable', 'numeric', 'min:0'],
            'kolesterol_maks_mg' => ['nullable', 'numeric', 'min:0'],
        ]);

        foreach ($data as $key => $value) {
            Pengaturan::set($key, $value);
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function storeBmiKategori(Request $request): RedirectResponse
    {
        $data = $this->validatedBmiKategori($request);

        BmiKategori::create($data);

        return back()->with('success', 'Kategori BMI berhasil ditambahkan.');
    }

    public function updateBmiKategori(Request $request, BmiKategori $bmiKategori): RedirectResponse
    {
        $data = $this->validatedBmiKategori($request);

        $bmiKategori->update($data);

        return back()->with('success', 'Kategori BMI berhasil diperbarui.');
    }

    public function destroyBmiKategori(BmiKategori $bmiKategori): RedirectResponse
    {
        $bmiKategori->delete();

        return back()->with('success', 'Kategori BMI berhasil dihapus.');
    }

    protected function validatedBmiKategori(Request $request): array
    {
        return $request->validate([
            'batas_atas' => ['nullable', 'numeric', 'min:0', 'max:999'],
            'label' => ['required', 'string', 'max:255'],
        ]);
    }

    public function storeLokasi(Request $request): RedirectResponse
    {
        $data = $this->validatedLokasi($request);

        $data['urutan'] = LokasiPraktik::query()->max('urutan') + 1;
        $data['aktif'] = true;

        LokasiPraktik::create($data);

        return back()->with('success', 'Lokasi praktik berhasil ditambahkan.');
    }

    public function updateLokasi(Request $request, LokasiPraktik $lokasi): RedirectResponse
    {
        $data = $this->validatedLokasi($request);
        $data['aktif'] = $request->boolean('aktif');

        $lokasi->update($data);

        return back()->with('success', 'Lokasi praktik berhasil diperbarui.');
    }

    public function destroyLokasi(LokasiPraktik $lokasi): RedirectResponse
    {
        $lokasi->delete();

        return back()->with('success', 'Lokasi praktik berhasil dihapus.');
    }

    protected function validatedLokasi(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'jadwal' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
