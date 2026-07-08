@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="grid-stats">
        <div class="stat-card">
            <div class="num">{{ $stats['jumlah_pasien'] }}</div>
            <div class="label">Jumlah Pasien</div>
        </div>
        <div class="stat-card">
            <div class="num">{{ $stats['perencanaan_bulan_ini'] }}</div>
            <div class="label">Perencanaan Bulan Ini</div>
        </div>
        <div class="stat-card">
            <div class="num">{{ $stats['jumlah_bahan'] }}</div>
            <div class="label">Bahan Makanan</div>
        </div>
        <div class="stat-card">
            <div class="num">{{ $stats['jumlah_edukasi'] }}</div>
            <div class="label">Butir Edukasi</div>
        </div>
    </div>

    <div class="card">
        <div class="toolbar">
            <div class="card-title" style="margin:0;">Pasien Terbaru</div>
            <a href="{{ route('pasien.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>
        @if ($pasienTerbaru->isEmpty())
            <div class="empty-state">Belum ada data pasien.</div>
        @else
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Usia</th>
                        <th>Jenis Kelamin</th>
                        <th>Diagnosis</th>
                        <th>Ditambahkan</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pasienTerbaru as $pasien)
                        <tr>
                            <td>{{ $pasien->nama }}</td>
                            <td>{{ $pasien->usia }} th</td>
                            <td>{{ $pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>{{ $pasien->diagnosis ?? '-' }}</td>
                            <td>{{ $pasien->created_at->translatedFormat('d M Y') }}</td>
                            <td>
                                <a href="{{ route('perencanaan.create', ['pasien_id' => $pasien->id]) }}" class="btn btn-sm">Buat Perencanaan</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
