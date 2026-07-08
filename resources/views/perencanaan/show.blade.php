@extends('layouts.app')

@section('title', 'Hasil Perencanaan')

@php
    if (!function_exists('diffClass')) {
        function diffClass($aktual, $target) {
            if (!$target) return '';
            $pct = abs($aktual - $target) / $target * 100;
            return $pct <= 5 ? 'txt-green' : 'txt-red';
        }
    }
@endphp

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <div class="card-title" style="margin:0;">{{ $perencanaan->pasien->nama }}</div>
                <div class="form-hint">
                    {{ $perencanaan->pasien->usia }} th &middot;
                    {{ $perencanaan->pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} &middot;
                    {{ $perencanaan->pasien->diagnosis ?? 'Tanpa diagnosis' }} &middot;
                    Tanggal: {{ $perencanaan->tanggal->translatedFormat('d F Y') }}
                </div>
            </div>
            <div>
                <a href="{{ route('perencanaan.cetak', $perencanaan) }}" target="_blank" class="btn">🖨️ Cetak Saran Makan</a>
            </div>
        </div>

        <table class="tbl">
            <thead>
                <tr><th></th><th>Energi (kkal)</th><th>Protein (g)</th><th>Lemak (g)</th><th>Karbohidrat (g)</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Target</strong></td>
                    <td>{{ number_format($perencanaan->kalori, 1) }}</td>
                    <td>{{ number_format($perencanaan->protein, 1) }}</td>
                    <td>{{ number_format($perencanaan->lemak, 1) }}</td>
                    <td>{{ number_format($perencanaan->karbo, 1) }}</td>
                </tr>
                <tr>
                    <td><strong>Aktual</strong></td>
                    <td class="{{ diffClass($aktual['total']['energi'], $perencanaan->kalori) }}">{{ number_format($aktual['total']['energi'], 1) }}</td>
                    <td class="{{ diffClass($aktual['total']['protein'], $perencanaan->protein) }}">{{ number_format($aktual['total']['protein'], 1) }} <small>({{ $aktual['persen_makro']['protein'] }}%)</small></td>
                    <td class="{{ diffClass($aktual['total']['lemak'], $perencanaan->lemak) }}">{{ number_format($aktual['total']['lemak'], 1) }} <small>({{ $aktual['persen_makro']['lemak'] }}%)</small></td>
                    <td class="{{ diffClass($aktual['total']['karbo'], $perencanaan->karbo) }}">{{ number_format($aktual['total']['karbo'], 1) }} <small>({{ $aktual['persen_makro']['karbo'] }}%)</small></td>
                </tr>
            </tbody>
        </table>
        <div class="form-hint" style="margin-top:8px;">Cairan: {{ $perencanaan->cairan ?? '-' }}</div>
    </div>

    <div class="card">
        <div class="card-title">Distribusi per Waktu Makan</div>
        <table class="tbl">
            <thead>
                <tr><th>Waktu Makan</th><th>Jam</th><th>Persen</th><th>Target (kkal)</th><th>Aktual (kkal)</th></tr>
            </thead>
            <tbody>
                @foreach ($perencanaan->slots as $i => $slot)
                    @php
                        $targetSlot = $perencanaan->kalori * $slot['persen'] / 100;
                        $aktualSlot = $aktual['per_slot'][$i]['energi'] ?? 0;
                    @endphp
                    <tr>
                        <td>{{ $slot['nama'] }}</td>
                        <td>{{ $slot['jam'] ?? '-' }}</td>
                        <td>{{ number_format($slot['persen'], 2) }}%</td>
                        <td>{{ number_format($targetSlot, 1) }}</td>
                        <td class="{{ diffClass($aktualSlot, $targetSlot) }}">{{ number_format($aktualSlot, 1) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <form method="POST" action="{{ route('perencanaan.update', $perencanaan) }}">
        @csrf
        @method('PATCH')

        <div class="card">
            <div class="card-title">Edukasi</div>
            @forelse ($edukasiGrouped as $kelompok => $daftar)
                <div style="margin-bottom:16px;">
                    <div style="font-weight:600;color:var(--hijau-dark);margin-bottom:8px;">{{ $kelompok }}</div>
                    @foreach ($daftar as $edukasi)
                        <label class="checkbox-row" style="font-weight:400;font-size:14px;margin-bottom:6px;">
                            <input type="checkbox" name="edukasi_ids[]" value="{{ $edukasi->id }}" {{ in_array($edukasi->id, $edukasiTerpilih) ? 'checked' : '' }}>
                            {{ $edukasi->teks }}
                        </label>
                    @endforeach
                </div>
            @empty
                <div class="empty-state">Belum ada data edukasi di master data.</div>
            @endforelse
        </div>

        <div class="card">
            <div class="card-title">Catatan</div>
            <textarea class="form-control" name="catatan" rows="3">{{ $perencanaan->catatan }}</textarea>
        </div>

        <div class="wizard-actions" style="margin-bottom:24px;">
            <a href="{{ route('riwayat.index') }}" class="btn btn-secondary">&larr; Kembali ke Riwayat</a>
            <button type="submit" class="btn">Simpan</button>
        </div>
    </form>
@endsection

@push('styles')
<style>
    .txt-green { color: var(--hijau-dark); font-weight: 600; }
    .txt-red { color: var(--merah); font-weight: 600; }
    .wizard-actions { display: flex; justify-content: space-between; }
</style>
@endpush
