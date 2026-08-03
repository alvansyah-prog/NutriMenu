@extends('layouts.app')

@section('title', 'Food Recall 24 Jam')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div class="card-title" style="margin:0;">Food Recall 24 Jam</div>
            <a href="{{ route('food-recall.create') }}" class="btn">+ Food Recall Baru</a>
        </div>

        @if ($foodRecalls->isEmpty())
            <div class="empty-state">Belum ada data food recall.</div>
        @else
            <input type="text" class="form-control table-search" placeholder="Cari pasien..." oninput="filterTableRows(this, '#foodRecallTable')">
            <table class="tbl" id="foodRecallTable">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pasien</th>
                        <th style="width:200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($foodRecalls as $fr)
                        <tr>
                            <td>{{ $fr->tanggal->translatedFormat('d M Y') }}</td>
                            <td>{{ $fr->pasien->nama ?? '-' }}</td>
                            <td>
                                <a href="{{ route('food-recall.show', $fr) }}" class="btn btn-outline btn-sm">Lihat</a>
                                <form method="POST" action="{{ route('food-recall.destroy', $fr) }}" style="display:inline;" onsubmit="return confirm('Hapus food recall ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
