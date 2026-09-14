@extends('layouts.app')

@section('title', 'Hasil Food Recall')

@php
    if (!function_exists('frDiffClass')) {
        function frDiffClass($aktual, $target) {
            if (!$target) return '';
            $pct = abs($aktual - $target) / $target * 100;
            return $pct <= 5 ? 'txt-green' : 'txt-red';
        }
    }

    $rincianPerWaktu = collect($aktual['rincian'])->groupBy(function ($r) {
        return $r['item']->waktuMakan->nama ?? 'Tidak spesifik';
    });
@endphp

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <div class="card-title" style="margin:0;">{{ $foodRecall->pasien->nama }}</div>
                <div class="form-hint">
                    {{ $foodRecall->pasien->usia }} th &middot;
                    {{ $foodRecall->pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} &middot;
                    Tanggal recall: {{ $foodRecall->tanggal->translatedFormat('d F Y') }}
                </div>
            </div>
            <form method="POST" action="{{ route('food-recall.destroy', $foodRecall) }}" onsubmit="return confirm('Hapus food recall ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </div>

        <table class="tbl">
            <thead>
                <tr><th></th><th>Energi (kkal)</th><th>Protein (g)</th><th>Lemak (g)</th><th>Karbohidrat (g)</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Asupan Aktual</strong></td>
                    <td class="{{ frDiffClass($aktual['total']['energi'], $foodRecall->kalori_target) }}">{{ number_format($aktual['total']['energi'], 1) }}</td>
                    <td class="{{ frDiffClass($aktual['total']['protein'], $foodRecall->protein_target) }}">{{ number_format($aktual['total']['protein'], 1) }} <small>({{ $aktual['persen_makro']['protein'] }}%)</small></td>
                    <td class="{{ frDiffClass($aktual['total']['lemak'], $foodRecall->lemak_target) }}">{{ number_format($aktual['total']['lemak'], 1) }} <small>({{ $aktual['persen_makro']['lemak'] }}%)</small></td>
                    <td class="{{ frDiffClass($aktual['total']['karbo'], $foodRecall->karbo_target) }}">{{ number_format($aktual['total']['karbo'], 1) }} <small>({{ $aktual['persen_makro']['karbo'] }}%)</small></td>
                </tr>
                @if ($foodRecall->kalori_target || $foodRecall->protein_target || $foodRecall->lemak_target || $foodRecall->karbo_target)
                    <tr>
                        <td><strong>Target</strong></td>
                        <td>{{ $foodRecall->kalori_target ? number_format($foodRecall->kalori_target, 1) : '-' }}</td>
                        <td>{{ $foodRecall->protein_target ? number_format($foodRecall->protein_target, 1) : '-' }}</td>
                        <td>{{ $foodRecall->lemak_target ? number_format($foodRecall->lemak_target, 1) : '-' }}</td>
                        <td>{{ $foodRecall->karbo_target ? number_format($foodRecall->karbo_target, 1) : '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Kesimpulan</strong></td>
                        @foreach (['energi', 'protein', 'lemak', 'karbo'] as $komponen)
                            <td>
                                @if ($aktual['verdict'][$komponen])
                                    <span class="badge {{ ['Kurang' => 'badge-gray', 'Sesuai' => 'badge-green', 'Berlebih' => 'badge-red'][$aktual['verdict'][$komponen]] ?? 'badge-gray' }}">{{ $aktual['verdict'][$komponen] }}</span>
                                @else
                                    <span class="form-hint">-</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endif
            </tbody>
        </table>
        <div class="form-hint" style="margin-top:6px;">Kesimpulan: &lt;90% target = Kurang, 90-110% = Sesuai, &gt;110% = Berlebih.</div>
    </div>

    @php
        $batas = $aktual['verdict_elektrolit']['batas'];
        $adaBatas = $batas['natrium_maks'] || $batas['kalium_min'] || $batas['kalium_maks'] || $batas['kolesterol_maks'];
        $badgeKelas = ['Kurang' => 'badge-gray', 'Sesuai' => 'badge-green', 'Berlebih' => 'badge-red'];

        $batasKaliumTeks = '-';
        if ($batas['kalium_min'] || $batas['kalium_maks']) {
            $bagian = array_filter([
                $batas['kalium_min'] ? 'min '.number_format($batas['kalium_min'], 0) : null,
                $batas['kalium_maks'] ? 'maks '.number_format($batas['kalium_maks'], 0) : null,
            ]);
            $batasKaliumTeks = implode(' / ', $bagian);
        }
    @endphp
    <div class="card">
        <div class="card-title">Natrium, Kalium &amp; Kolesterol</div>
        <table class="tbl">
            <thead>
                <tr><th></th><th>Natrium (mg)</th><th>Kalium (mg)</th><th>Kolesterol (mg)</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Asupan Aktual</strong></td>
                    <td>{{ number_format($aktual['total']['natrium'], 1) }}</td>
                    <td>{{ number_format($aktual['total']['kalium'], 1) }}</td>
                    <td>{{ number_format($aktual['total']['kolesterol'], 1) }}</td>
                </tr>
                @if ($adaBatas)
                    <tr>
                        <td><strong>Batas Anjuran</strong></td>
                        <td>{{ $batas['natrium_maks'] ? 'maks '.number_format($batas['natrium_maks'], 0) : '-' }}</td>
                        <td>{{ $batasKaliumTeks }}</td>
                        <td>{{ $batas['kolesterol_maks'] ? 'maks '.number_format($batas['kolesterol_maks'], 0) : '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Kesimpulan</strong></td>
                        @foreach (['natrium', 'kalium', 'kolesterol'] as $komponen)
                            <td>
                                @if ($aktual['verdict_elektrolit'][$komponen])
                                    <span class="badge {{ $badgeKelas[$aktual['verdict_elektrolit'][$komponen]] ?? 'badge-gray' }}">{{ $aktual['verdict_elektrolit'][$komponen] }}</span>
                                @else
                                    <span class="form-hint">-</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endif
            </tbody>
        </table>
        <div class="form-hint" style="margin-top:6px;">
            Batas anjuran diatur di halaman Pengaturan (berlaku umum, bukan khusus per pasien).
            @if (array_filter($aktual['data_tidak_lengkap']))
                <br>Catatan: {{ collect($aktual['data_tidak_lengkap'])->filter()->keys()->map(fn ($k) => ucfirst($k))->implode(', ') }} pada sebagian bahan/makanan belum ada datanya — total di atas kemungkinan under-estimate.
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-title">Rincian Asupan per Waktu Makan</div>
        @forelse ($rincianPerWaktu as $namaWaktu => $daftar)
            <div style="margin-bottom:16px;">
                <div style="font-weight:600;color:var(--hijau-dark);margin-bottom:8px;">{{ $namaWaktu }}</div>
                <table class="tbl">
                    <thead>
                        <tr><th>Bahan</th><th>URT</th><th>Gram</th><th>E</th><th>P</th><th>L</th><th>KH</th><th>Na (mg)</th><th>K (mg)</th><th>Kolesterol (mg)</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($daftar as $r)
                            <tr>
                                <td>
                                    {{ $r['nama_tampil'] }}
                                    @if ($r['golongan'])
                                        <span class="form-hint">({{ $r['golongan']->nama_lengkap }})</span>
                                    @elseif ($r['item']->tkpi_makanan_id)
                                        <span class="form-hint">(TKPI)</span>
                                    @else
                                        <span class="form-hint">(input manual)</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($r['item']->urt_dimakan)
                                        {{ rtrim(rtrim(number_format($r['item']->urt_dimakan, 2), '0'), '.') }}
                                        @if ($r['bahan'] && $r['bahan']->urt_satuan) {{ $r['bahan']->urt_satuan }} @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ number_format($r['item']->gram_dimakan, 1) }} g</td>
                                <td>{{ number_format($r['energi'], 1) }}</td>
                                <td>{{ number_format($r['protein'], 1) }}</td>
                                <td>{{ number_format($r['lemak'], 1) }}</td>
                                <td>{{ number_format($r['karbo'], 1) }}</td>
                                <td>{{ $r['natrium'] !== null ? number_format($r['natrium'], 1) : '-' }}</td>
                                <td>{{ $r['kalium'] !== null ? number_format($r['kalium'], 1) : '-' }}</td>
                                <td>{{ $r['kolesterol'] !== null ? number_format($r['kolesterol'], 1) : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @empty
            <div class="empty-state">Belum ada item tercatat.</div>
        @endforelse

        @if ($foodRecall->catatan)
            <div class="form-group">
                <label>Catatan</label>
                <div class="info-box">{{ $foodRecall->catatan }}</div>
            </div>
        @endif
    </div>

    <a href="{{ route('food-recall.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
@endsection

@push('styles')
<style>
    .txt-green { color: var(--hijau-dark); font-weight: 600; }
    .txt-red { color: var(--merah); font-weight: 600; }
</style>
@endpush
