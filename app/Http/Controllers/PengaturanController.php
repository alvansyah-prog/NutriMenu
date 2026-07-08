<?php

namespace App\Http\Controllers;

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
        ];

        $lokasiPraktiks = LokasiPraktik::query()->orderBy('urutan')->get();

        return view('pengaturan.index', compact('pengaturan', 'lokasiPraktiks'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_dokter' => ['required', 'string', 'max:255'],
            'gelar_sub' => ['nullable', 'string', 'max:255'],
            'cairan_default' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($data as $key => $value) {
            Pengaturan::set($key, $value);
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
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
