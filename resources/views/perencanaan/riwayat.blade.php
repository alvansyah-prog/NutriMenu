@extends('layouts.app')

@section('title', 'Riwayat Perencanaan')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div class="card-title" style="margin:0;">Riwayat Perencanaan</div>
            <a href="{{ route('perencanaan.create') }}" class="btn">+ Perencanaan Baru</a>
        </div>

        @if ($perencanaans->isEmpty())
            <div class="empty-state">Belum ada riwayat perencanaan.</div>
        @else
            <input type="text" class="form-control table-search" placeholder="Cari pasien/diagnosis..." oninput="filterTableRows(this, '#riwayatTable')">
            <table class="tbl" id="riwayatTable">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pasien</th>
                        <th>Diagnosis</th>
                        <th>Kalori</th>
                        <th style="width:230px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($perencanaans as $p)
                        <tr>
                            <td>{{ $p->tanggal->translatedFormat('d M Y') }}</td>
                            <td>{{ $p->pasien->nama ?? '-' }}</td>
                            <td>{{ $p->pasien->diagnosis ?? '-' }}</td>
                            <td>{{ number_format($p->kalori, 0) }} kkal</td>
                            <td class="riwayat-aksi">
                                <a href="{{ route('perencanaan.show', $p) }}" class="btn btn-outline btn-xs">Lihat</a>
                                <a href="{{ route('perencanaan.edit', $p) }}" class="btn btn-outline btn-xs">Edit</a>
                                <a href="{{ route('perencanaan.cetak', $p) }}" target="_blank" class="btn btn-outline btn-xs">Cetak</a>
                                <a href="{{ route('perencanaan.create', ['from' => $p->id]) }}" class="btn btn-outline btn-xs">Duplikat</a>
                                <form method="POST" action="{{ route('perencanaan.destroy', $p) }}" style="display:inline;" onsubmit="return confirm('Hapus riwayat perencanaan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-xs">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection

@push('styles')
<style>
    .riwayat-aksi { display: flex; flex-wrap: wrap; gap: 5px; }
    .riwayat-aksi form { display: inline-flex; }
    .btn.btn-xs { padding: 3px 8px; font-size: 11.5px; }
</style>
@endpush
