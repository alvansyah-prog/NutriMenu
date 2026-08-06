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

    {{-- Form kecil "tambah bahan lain" per slot, DIDEKLARASIKAN DI LUAR form
         besar di bawah (HTML tidak boleh ada <form> bersarang di dalam
         <form> lain — kalau bersarang, browser otomatis menutup form besar
         lebih awal dan tombol "Simpan Pilihan Bahan" jadi tidak berfungsi).
         Kontrol yang kelihatan (select/tombol) taruh di dalam checklist lewat
         atribut form="tambahBahanForm{index}" supaya tetap nyambung ke form
         ini. --}}
    @foreach ($bahanPerSlot as $slotIndex => $data)
        <form id="tambahBahanForm{{ $slotIndex }}" method="POST" action="{{ route('perencanaan.tambah-bahan-lain', $perencanaan) }}" style="display:none;">
            @csrf
            <input type="hidden" name="slot_index" value="{{ $slotIndex }}">
        </form>
    @endforeach

    <form method="POST" action="{{ route('perencanaan.update', $perencanaan) }}">
        @csrf
        @method('PATCH')

        <div class="card">
            <div class="card-title">Pilih Bahan Makanan per Waktu Makan untuk Lembar Cetak</div>
            <div class="form-hint" style="margin-bottom:14px;">
                Untuk tiap waktu makan, centang beberapa bahan saja (mis. 3-5) per golongan yang realistis untuk pasien ini — supaya lembar cetak tidak menampilkan puluhan pilihan sekaligus, dan bisa beda-beda antar waktu makan (mis. bubur/roti untuk sarapan, nasi untuk makan siang).
                <b>Kalau tidak dicentang sama sekali untuk suatu golongan di suatu waktu makan, lembar cetak akan menampilkan "Belum ada bahan makanan yang dipilih" untuk bagian itu</b> — bukan menampilkan semua pilihan lagi.
            </div>
            @forelse ($bahanPerSlot as $slotIndex => $data)
                <div style="margin-bottom:22px;padding-bottom:18px;border-bottom:1px solid var(--border);">
                    <div style="font-weight:700;color:var(--hijau-dark);margin-bottom:10px;">
                        {{ $data['slot']['nama'] }}{{ !empty($data['slot']['jam']) ? ' ('.$data['slot']['jam'].')' : '' }}
                    </div>

                    @if (($data['tipe'] ?? 'utama') === 'selingan')
                        {{-- Selingan: satu daftar rata tanpa header Golongan, tiap bahan
                             langsung menunjukkan energi/protein/lemak/karbo per porsi.
                             Dokter tetap memilih sendiri bahan mana yang cocok utk pasien
                             ini lewat checkbox — tersimpan khusus utk rencana ini. --}}
                        <div class="form-hint" style="margin-bottom:8px;">Centang makanan selingan yang cocok untuk pasien ini (nilai gizi per porsi ditampilkan di tiap pilihan).</div>
                        @php
                            $semuaBahanSelingan = collect($data['golongans'])
                                ->flatMap(fn ($entry) => $entry['bahans']->map(fn ($b) => ['bahan' => $b, 'golongan' => $entry['golongan']]));
                        @endphp
                        @if ($semuaBahanSelingan->isEmpty())
                            <div class="form-hint">Belum ada bahan selingan aktif untuk waktu makan ini (atau semua tersaring karena Modifikasi Diet pasien).</div>
                        @else
                            <div style="display:flex;flex-wrap:wrap;gap:8px 18px;">
                                @foreach ($semuaBahanSelingan as $item)
                                    @php [$bahan, $golongan] = [$item['bahan'], $item['golongan']]; @endphp
                                    <label class="checkbox-row" style="font-weight:400;font-size:13.5px;">
                                        <input type="checkbox" name="bahan_pilihan[{{ $slotIndex }}][{{ $golongan->id }}][]" value="{{ $bahan->id }}"
                                            {{ in_array($bahan->id, $perencanaan->bahanTerpilihUntuk($slotIndex, $golongan->id)) ? 'checked' : '' }}>
                                        {{ $bahan->nama }}
                                        <small style="opacity:.65;">
                                            ({{ number_format($golongan->energi, 0) }} kkal, P {{ number_format($golongan->protein, 1) }}g, L {{ number_format($golongan->lemak, 1) }}g, KH {{ number_format($golongan->karbo, 1) }}g / porsi)
                                        </small>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    @else
                        @foreach ($data['golongans'] as $entry)
                            @php $golonganId = $entry['golongan']->id; @endphp
                            <div style="margin-bottom:12px;padding-left:8px;">
                                <div style="font-weight:600;font-size:13.5px;margin-bottom:6px;">
                                    {{ $entry['golongan']->nama }}{{ $entry['golongan']->sub ? ' — '.$entry['golongan']->sub : '' }}
                                </div>
                                @if ($entry['bahans']->isEmpty())
                                    <div class="form-hint">Belum ada bahan makanan aktif untuk golongan ini di waktu makan ini (atau semua tersaring karena Modifikasi Diet pasien).</div>
                                @else
                                    <div style="display:flex;flex-wrap:wrap;gap:8px 18px;">
                                        @foreach ($entry['bahans'] as $bahan)
                                            <label class="checkbox-row" style="font-weight:400;font-size:13.5px;">
                                                <input type="checkbox" name="bahan_pilihan[{{ $slotIndex }}][{{ $golonganId }}][]" value="{{ $bahan->id }}"
                                                    {{ in_array($bahan->id, $perencanaan->bahanTerpilihUntuk($slotIndex, $golonganId)) ? 'checked' : '' }}>
                                                {{ $bahan->nama }}
                                                @if ($bahan->natrium_mg !== null || $bahan->kalium_mg !== null)
                                                    <small style="opacity:.65;">
                                                        ({{ $bahan->natrium_mg !== null ? 'Na '.number_format($bahan->natrium_mg,0).'mg' : '' }}{{ $bahan->natrium_mg !== null && $bahan->kalium_mg !== null ? ', ' : '' }}{{ $bahan->kalium_mg !== null ? 'K '.number_format($bahan->kalium_mg,0).'mg' : '' }})
                                                    </small>
                                                @endif
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @endif

                    <div style="margin-top:10px;padding:10px;background:#f7f9f7;border-radius:6px;">
                        <div style="font-weight:600;font-size:13px;margin-bottom:8px;">+ Tambah bahan lain (cari dari database Bahan/DBKM)</div>

                        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                            <select form="tambahBahanForm{{ $slotIndex }}" name="bahan_id" class="form-control" style="max-width:420px;" required>
                                <option value="">-- cari nama bahan --</option>
                                @foreach ($golongans as $golongan)
                                    @foreach ($golongan->bahans as $b)
                                        <option value="{{ $b->id }}">{{ $b->nama }} — {{ $golongan->nama }}{{ $golongan->sub ? ' ('.$golongan->sub.')' : '' }}</option>
                                    @endforeach
                                @endforeach
                            </select>
                            <button form="tambahBahanForm{{ $slotIndex }}" type="submit" class="btn btn-sm">+ Tambah</button>
                        </div>

                        <div class="form-hint" style="margin-top:6px;">
                            Langsung tercentang di golongannya sendiri untuk waktu makan ini — berguna kalau bahan itu tersaring dari checklist normal (mis. dibatasi waktu tertentu).
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">Belum ada porsi apa pun yang terisi di rencana ini.</div>
            @endforelse
        </div>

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
