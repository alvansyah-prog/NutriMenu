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
        <form id="tambahBahanForm{{ $slotIndex }}" method="POST" action="{{ route('perencanaan.tambah-bahan-lain', $perencanaan) }}" style="display:none;" data-tipe="{{ $data['tipe'] ?? 'utama' }}" onsubmit="return submitTambahBahan(event, {{ $slotIndex }})">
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
                            <div id="bahanContainer-{{ $slotIndex }}" style="display:flex;flex-wrap:wrap;gap:8px 18px;">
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
                                    <span class="form-hint" style="font-weight:400;">(porsi golongan ini di waktu makan ini: {{ rtrim(rtrim(number_format($entry['porsi'], 2), '0'), '.') }})</span>
                                </div>
                                @if ($entry['bahans']->isEmpty())
                                    <div class="form-hint">Belum ada bahan makanan aktif untuk golongan ini di waktu makan ini (atau semua tersaring karena Modifikasi Diet pasien).</div>
                                @else
                                    <div id="bahanContainer-{{ $slotIndex }}-{{ $golonganId }}" data-target-porsi="{{ $entry['porsi'] }}" style="display:flex;flex-wrap:wrap;gap:8px 18px;">
                                        @foreach ($entry['bahans'] as $bahan)
                                            <label class="checkbox-row" style="font-weight:400;font-size:13.5px;">
                                                <input type="checkbox" name="bahan_pilihan[{{ $slotIndex }}][{{ $golonganId }}][]" value="{{ $bahan->id }}"
                                                    {{ in_array($bahan->id, $perencanaan->bahanTerpilihUntuk($slotIndex, $golonganId)) ? 'checked' : '' }}>
                                                {{ $bahan->nama }}
                                                <input type="number" step="0.1" min="0" class="kombinasi-porsi" style="width:56px;padding:2px 4px;font-size:12px;" placeholder="porsi"
                                                    name="bahan_porsi[{{ $slotIndex }}][{{ $golonganId }}][{{ $bahan->id }}]"
                                                    value="{{ $bahanPorsi[$slotIndex][$golonganId][$bahan->id] ?? '' }}"
                                                    oninput="updatePorsiSumHint({{ $slotIndex }}, {{ $golonganId }})"
                                                    title="Opsional — isi kalau mau kombinasikan bahan ini dengan bahan lain (porsi dibagi), bukan pilih salah satu">
                                                <small style="opacity:.65;">
                                                    ({{ number_format($entry['golongan']->energi, 0) }} kkal, P {{ number_format($entry['golongan']->protein, 1) }}g, L {{ number_format($entry['golongan']->lemak, 1) }}g, KH {{ number_format($entry['golongan']->karbo, 1) }}g / porsi{{ $bahan->natrium_mg !== null || $bahan->kalium_mg !== null ? '; ' : '' }}{{ $bahan->natrium_mg !== null ? 'Na '.number_format($bahan->natrium_mg,0).'mg' : '' }}{{ $bahan->natrium_mg !== null && $bahan->kalium_mg !== null ? ', ' : '' }}{{ $bahan->kalium_mg !== null ? 'K '.number_format($bahan->kalium_mg,0).'mg' : '' }})
                                                </small>
                                            </label>
                                        @endforeach
                                    </div>
                                    <div class="form-hint" id="porsiSumHint-{{ $slotIndex }}-{{ $golonganId }}" style="margin-top:4px;"></div>
                                @endif
                            </div>
                        @endforeach
                    @endif

                    @if (count($bahanPerSlot) > 1)
                        <div style="margin-top:10px;padding:10px;background:#f7f9f7;border-radius:6px;">
                            <div style="font-weight:600;font-size:13px;margin-bottom:8px;">📋 Salin pilihan bahan dari waktu makan lain</div>
                            <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                                <select id="salinSumber{{ $slotIndex }}" class="form-control" style="max-width:260px;">
                                    <option value="">-- pilih waktu makan sumber --</option>
                                    @foreach ($bahanPerSlot as $otherIndex => $otherData)
                                        @if ($otherIndex !== $slotIndex)
                                            <option value="{{ $otherIndex }}">{{ $otherData['slot']['nama'] }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-outline btn-sm" onclick="salinBahanDariSlot({{ $slotIndex }}, document.getElementById('salinSumber{{ $slotIndex }}').value)">Salin ke sini</button>
                            </div>
                            <div class="form-hint" style="margin-top:6px;">
                                Mengganti seluruh centang di waktu makan ini supaya sama persis dengan waktu makan sumber — berguna kalau menunya memang mau disamakan (mis. makan malam = makan siang), supaya tidak perlu mencentang ulang satu-satu.
                            </div>
                        </div>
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

@push('scripts')
<script>
    const TAMBAH_BAHAN_URL = @json(route('perencanaan.tambah-bahan-lain', $perencanaan));

    // "Salin pilihan bahan dari waktu makan lain" — murni baca/tulis checkbox
    // yang sudah ada di DOM (semua slot sudah dirender dalam 1 form besar yang
    // sama), tidak perlu request baru utk bahan yang sudah muncul sbg opsi di
    // slot tujuan. Kalau bahan sumber tidak muncul sbg opsi normal di slot
    // tujuan (mis. tersaring waktu makan), dipakaikan jalur AJAX yang sama
    // dengan "+ Tambah bahan lain" supaya tetap tersimpan & tercentang.
    function salinBahanDariSlot(dstSlotIndex, srcSlotIndex) {
        if (!srcSlotIndex) { alert('Pilih waktu makan sumber terlebih dahulu.'); return; }
        srcSlotIndex = parseInt(srcSlotIndex, 10);
        if (srcSlotIndex === dstSlotIndex) return;

        if (!confirm('Semua centang (dan porsi kombinasi bila ada) bahan makanan di waktu makan ini akan DIGANTI supaya sama persis dengan waktu makan sumber. Lanjutkan?')) return;

        const sumberTerpilih = Array.from(document.querySelectorAll(`input[name^="bahan_pilihan[${srcSlotIndex}]["]:checked`))
            .map(cb => {
                const m = cb.name.match(/^bahan_pilihan\[\d+\]\[(\d+)\]\[\]$/);
                if (!m) return null;
                const porsiInput = cb.closest('label')?.querySelector('input.kombinasi-porsi');
                return { golonganId: parseInt(m[1], 10), bahanId: parseInt(cb.value, 10), porsi: porsiInput ? porsiInput.value : '' };
            })
            .filter(Boolean);

        document.querySelectorAll(`input[name^="bahan_pilihan[${dstSlotIndex}]["]`).forEach(cb => { cb.checked = false; });
        document.querySelectorAll(`input[name^="bahan_porsi[${dstSlotIndex}]["]`).forEach(inp => { inp.value = ''; });

        const golonganTersentuh = new Set();

        sumberTerpilih.forEach(({ golonganId, bahanId, porsi }) => {
            golonganTersentuh.add(golonganId);
            const existing = document.querySelector(`input[name="bahan_pilihan[${dstSlotIndex}][${golonganId}][]"][value="${bahanId}"]`);
            if (existing) {
                existing.checked = true;
                const porsiInput = existing.closest('label')?.querySelector('input.kombinasi-porsi');
                if (porsiInput) porsiInput.value = porsi;
                return;
            }

            fetch(TAMBAH_BAHAN_URL, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': window.CSRF_TOKEN,
                },
                body: new URLSearchParams({ slot_index: dstSlotIndex, bahan_id: bahanId }),
            })
            .then(async res => {
                if (!res.ok) return;
                let data = null;
                try { data = await res.json(); } catch (e) {}
                if (!data) return;
                tambahkanBahanKeChecklist(data);
                const injected = document.querySelector(`input[name="bahan_pilihan[${dstSlotIndex}][${golonganId}][]"][value="${bahanId}"]`);
                const porsiInput = injected?.closest('label')?.querySelector('input.kombinasi-porsi');
                if (porsiInput) porsiInput.value = porsi;
                updatePorsiSumHint(dstSlotIndex, golonganId);
            })
            .catch(() => {});
        });

        golonganTersentuh.forEach(golonganId => updatePorsiSumHint(dstSlotIndex, golonganId));
    }

    // "+ Tambah bahan lain" dikirim lewat fetch() (bukan submit form biasa)
    // supaya TIDAK memuat ulang halaman — reload penuh sebelumnya menghapus
    // centang/perubahan checklist bahan lain yang belum sempat disimpan lewat
    // tombol "Simpan" di form besar (bug: "reset ulang dari depan").
    function submitTambahBahan(event, slotIndex) {
        event.preventDefault();
        const form = event.target;
        const select = form.querySelector('select[name=bahan_id]');

        if (!select || !select.value) {
            alert('Pilih nama bahan terlebih dahulu.');
            return false;
        }

        fetch(form.action, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': window.CSRF_TOKEN },
            body: new FormData(form),
        })
        .then(async res => {
            let data = null;
            try { data = await res.json(); } catch (e) {}

            if (!res.ok) {
                const msg = data?.errors ? Object.values(data.errors).flat().join('\n') : (data?.message || 'Gagal menambahkan bahan.');
                alert(msg);
                return;
            }

            tambahkanBahanKeChecklist(data);
            select.value = '';
        })
        .catch(() => alert('Terjadi kesalahan jaringan. Coba lagi.'));

        return false;
    }

    function fmt0(n) { return Number(n).toFixed(0); }
    function fmt1(n) { return Number(n).toFixed(1); }

    function tambahkanBahanKeChecklist(data) {
        const { slot_index, bahan, golongan } = data;
        const tipe = document.getElementById('tambahBahanForm' + slot_index)?.dataset.tipe || 'utama';
        const containerId = tipe === 'selingan' ? `bahanContainer-${slot_index}` : `bahanContainer-${slot_index}-${golongan.id}`;
        const container = document.getElementById(containerId);

        if (!container) {
            alert(`"${bahan.nama}" tersimpan, tapi belum bisa ditampilkan di daftar ini (golongan "${golongan.nama}" belum punya porsi terisi di waktu makan ini).`);
            return;
        }

        // Kalau checkbox bahan ini sudah ada di daftar (cuma belum tercentang),
        // cukup centang yang sudah ada — jangan buat elemen duplikat.
        const existing = container.querySelector(`input[value="${bahan.id}"]`);
        if (existing) {
            existing.checked = true;
            return;
        }

        const giziParts = [
            `${fmt0(golongan.energi)} kkal`,
            `P ${fmt1(golongan.protein)}g`,
            `L ${fmt1(golongan.lemak)}g`,
            `KH ${fmt1(golongan.karbo)}g / porsi`,
        ];
        const naK = [];
        if (bahan.natrium_mg !== null) naK.push(`Na ${fmt0(bahan.natrium_mg)}mg`);
        if (bahan.kalium_mg !== null) naK.push(`K ${fmt0(bahan.kalium_mg)}mg`);
        let giziTeks = giziParts.join(', ');
        if (naK.length) giziTeks += '; ' + naK.join(', ');

        const label = document.createElement('label');
        label.className = 'checkbox-row';
        label.style.fontWeight = '400';
        label.style.fontSize = '13.5px';

        const input = document.createElement('input');
        input.type = 'checkbox';
        input.name = `bahan_pilihan[${slot_index}][${golongan.id}][]`;
        input.value = bahan.id;
        input.checked = true;
        label.appendChild(input);
        label.appendChild(document.createTextNode(' ' + bahan.nama + ' '));

        // Input porsi kombinasi cuma utk waktu makan utama — camilan/selingan
        // tetap satu daftar rata tanpa mode kombinasi (lihat cetak.blade.php).
        if (tipe !== 'selingan') {
            const porsiInput = document.createElement('input');
            porsiInput.type = 'number';
            porsiInput.step = '0.1';
            porsiInput.min = '0';
            porsiInput.className = 'kombinasi-porsi';
            porsiInput.style.width = '56px';
            porsiInput.style.padding = '2px 4px';
            porsiInput.style.fontSize = '12px';
            porsiInput.placeholder = 'porsi';
            porsiInput.title = 'Opsional — isi kalau mau kombinasikan bahan ini dengan bahan lain (porsi dibagi), bukan pilih salah satu';
            porsiInput.name = `bahan_porsi[${slot_index}][${golongan.id}][${bahan.id}]`;
            porsiInput.oninput = () => updatePorsiSumHint(slot_index, golongan.id);
            label.appendChild(porsiInput);
        }

        const small = document.createElement('small');
        small.style.opacity = '.65';
        small.textContent = `(${giziTeks})`;
        label.appendChild(small);

        container.appendChild(label);
    }

    // Hint live jumlah porsi yang sudah dialokasikan lewat input "kombinasi"
    // vs target porsi golongan itu di slot ini — cuma tampil kalau minimal 1
    // input porsi diisi (supaya mode "pilih salah satu" yang biasa, tanpa
    // porsi diisi sama sekali, tidak menampilkan hint yang tidak relevan).
    function updatePorsiSumHint(slotIndex, golonganId) {
        const container = document.getElementById(`bahanContainer-${slotIndex}-${golonganId}`);
        const hint = document.getElementById(`porsiSumHint-${slotIndex}-${golonganId}`);
        if (!container || !hint) return;

        const target = parseFloat(container.dataset.targetPorsi) || 0;
        let total = 0;
        let adaIsi = false;
        container.querySelectorAll('input.kombinasi-porsi').forEach(inp => {
            const v = parseFloat(inp.value);
            if (isFinite(v) && v > 0) { total += v; adaIsi = true; }
        });

        if (!adaIsi) {
            hint.textContent = '';
            return;
        }

        const cocok = Math.abs(total - target) < 0.05;
        hint.innerHTML = `Mode kombinasi aktif — total porsi terisi: <b class="${cocok ? 'txt-green' : 'txt-red'}">${total.toFixed(2)}</b> dari target ${target.toFixed(2)} porsi golongan ini.`;
    }

    document.querySelectorAll('[id^="bahanContainer-"][data-target-porsi]').forEach(el => {
        const parts = el.id.replace('bahanContainer-', '').split('-');
        if (parts.length === 2) updatePorsiSumHint(parseInt(parts[0], 10), parseInt(parts[1], 10));
    });
</script>
@endpush
