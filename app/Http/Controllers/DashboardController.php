<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Edukasi;
use App\Models\Pasien;
use App\Models\Perencanaan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'jumlah_pasien' => Pasien::query()->count(),
            'perencanaan_bulan_ini' => Perencanaan::query()
                ->whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year)
                ->count(),
            'jumlah_bahan' => Bahan::query()->count(),
            'jumlah_edukasi' => Edukasi::query()->count(),
        ];

        $pasienTerbaru = Pasien::query()->latest()->take(8)->get();

        return view('dashboard', compact('stats', 'pasienTerbaru'));
    }
}
