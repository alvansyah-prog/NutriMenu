<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saran Makan — {{ $perencanaan->pasien->nama }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #eef3f0;
            color: #223a30;
        }
        .sheet { max-width: 800px; margin: 20px auto; background: #fff; border-radius: 14px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,.08); }

        .header {
            background: linear-gradient(135deg, #1e7a4f, #155c3b);
            color: #fff;
            padding: 26px 30px;
        }
        .header .doc-name { font-size: 22px; font-weight: 700; }
        .header .doc-sub { font-size: 13px; opacity: .9; margin-top: 2px; }
        .header .tanggal { font-size: 12.5px; opacity: .85; margin-top: 10px; }
        .header .brand { float: right; font-size: 13px; opacity: .85; }

        .body-pad { padding: 22px 30px 30px; }

        .patient-card {
            background: #f4f9f6;
            border: 1px solid #dfe7e3;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 16px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px 26px;
            font-size: 13.5px;
        }
        .patient-card b { color: #155c3b; }

        .stat-row { display: flex; gap: 12px; margin-bottom: 20px; }
        .stat-mini {
            flex: 1;
            border-radius: 10px;
            padding: 12px 14px;
            background: #e8f4ee;
            border: 1px solid #cfe8db;
            text-align: center;
        }
        .stat-mini .lbl { font-size: 11.5px; color: #4c6a5c; text-transform: uppercase; letter-spacing: .04em; }
        .stat-mini .val { font-size: 19px; font-weight: 700; color: #155c3b; margin-top: 3px; }

        .slot-card {
            border: 1px solid #dfe7e3;
            border-radius: 10px;
            margin-bottom: 16px;
            overflow: hidden;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .slot-header {
            background: linear-gradient(135deg, #1e7a4f, #24956279);
            background-color: #1e7a4f;
            color: #fff;
            padding: 10px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14.5px;
            font-weight: 600;
        }
        .slot-header .jam { font-weight: 400; font-size: 12.5px; opacity: .9; }
        .slot-body { padding: 14px 16px; }

        .kategori-row { display: flex; gap: 12px; margin-bottom: 10px; align-items: flex-start; }
        .kategori-row:last-child { margin-bottom: 0; }
        .chip {
            flex-shrink: 0;
            background: #155c3b;
            color: #fff;
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
            white-space: nowrap;
            margin-top: 1px;
        }
        .kategori-isi { font-size: 13.5px; line-height: 1.5; }
        .kategori-isi.kategori-kosong { font-style: italic; color: #999; }
        .kategori-isi[contenteditable="true"] {
            border-radius: 5px;
            padding: 2px 5px;
            margin: -2px -5px;
            cursor: text;
        }
        .kategori-isi[contenteditable="true"]:hover { outline: 1px dashed #9db8ab; }
        .kategori-isi[contenteditable="true"]:focus { outline: 1px solid #1e7a4f; background: #f4f9f6; }
        .kategori-isi.teks-override { border-left: 3px solid #1e7a4f; padding-left: 8px; }
        .kategori-isi:empty::before { content: attr(data-placeholder); font-style: italic; color: #999; }

        .auto-baris { font-size: 11.5px; color: #6b7a75; margin-top: 3px; display: flex; align-items: baseline; gap: 6px; flex-wrap: wrap; }
        .auto-baris b { color: #4c6a5c; font-weight: 600; }
        .btn-reset-teks {
            background: none;
            border: none;
            color: #1e7a4f;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
            padding: 0;
            text-decoration: underline;
            flex-shrink: 0;
        }

        .note-box {
            background: #fdf6e8;
            border: 1px solid #f0e0b3;
            border-radius: 10px;
            padding: 14px 18px;
            font-size: 13px;
            margin-top: 6px;
        }
        .note-box .title { font-weight: 700; color: #8a6d1f; margin-bottom: 8px; }
        .note-box ul { margin: 0 0 0 18px; padding: 0; }
        .note-box li { margin-bottom: 4px; }

        .keterangan-kecil { font-size: 11.5px; color: #6b7a75; margin-top: 14px; font-style: italic; }

        .footer {
            border-top: 1px solid #dfe7e3;
            padding: 16px 30px;
            display: flex;
            gap: 20px;
            font-size: 11.5px;
            color: #4c6a5c;
        }
        .footer .kolom { flex: 1; }
        .footer .kolom b { display: block; color: #155c3b; margin-bottom: 3px; }

        .print-bar { max-width: 800px; margin: 0 auto 10px; text-align: right; }
        .btn-print, .btn-edit {
            background: #1e7a4f;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
            display: inline-block;
            text-decoration: none;
        }
        .btn-edit {
            background: #fff;
            color: #1e7a4f;
            border: 1px solid #1e7a4f;
            margin-right: 8px;
        }

        @media print {
            body { background: #fff; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .sheet { box-shadow: none; margin: 0; border-radius: 0; max-width: 100%; }
            .print-bar { display: none; }
            .kategori-isi[contenteditable="true"] { padding: 0; margin: 0; }
            .kategori-isi.teks-override { border-left: none; padding-left: 0; }
            .auto-baris { display: none; }
            @page { size: A4; margin: 12mm; }
        }
    </style>
</head>
<body>
    <div class="print-bar">
        <a class="btn-edit" href="{{ route('perencanaan.edit', $perencanaan) }}">✏️ Edit Perencanaan</a>
        <button class="btn-print" onclick="cetakSetelahTersimpan(this)">🖨️ Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="header">
            <span class="brand">🥗 NutriWIF</span>
            <div class="doc-name">{{ $dokter['nama'] }}</div>
            <div class="doc-sub">{{ $dokter['gelar_sub'] }}</div>
            <div class="tanggal">Saran Makan tanggal {{ $perencanaan->tanggal->translatedFormat('d F Y') }}</div>
        </div>

        <div class="body-pad">
            <div class="patient-card">
                <div><b>Nama:</b> {{ $perencanaan->pasien->nama }}</div>
                <div><b>Usia:</b> {{ $perencanaan->pasien->usia }} tahun</div>
                <div><b>Jenis Kelamin:</b> {{ $perencanaan->pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                @if ($perencanaan->pasien->diagnosis)
                    <div><b>Diagnosis:</b> {{ $perencanaan->pasien->diagnosis }}</div>
                @endif
                @if ($perencanaan->pasien->bmi)
                    <div><b>BMI:</b> {{ number_format($perencanaan->pasien->bmi, 1) }} ({{ $perencanaan->pasien->bmi_kategori }})</div>
                @endif
            </div>

            <div class="stat-row">
                <div class="stat-mini">
                    <div class="lbl">Air Putih</div>
                    <div class="val">{{ $perencanaan->cairan ?? '-' }}</div>
                </div>
            </div>

            @php
                // Bahan yang boleh tampil HARUS sudah dicentang nutrisionis di
                // halaman Hasil Perencanaan, per waktu makan & per golongan.
                // Kalau belum pernah dicentang sama sekali untuk kombinasi itu,
                // JANGAN tampilkan bahan apa pun — biarkan kosong / beri pesan
                // "Belum ada bahan makanan yang dipilih" (bukan tampilkan semua).
                // bahanTerpilihUntuk() juga aman terhadap data format lama
                // (sebelum dipecah per waktu makan) — dianggap belum dipilih.
                $cocokPilihan = function ($slotIndex, $golonganId, $bahanId) use ($perencanaan) {
                    return in_array($bahanId, $perencanaan->bahanTerpilihUntuk($slotIndex, $golonganId));
                };

                $formatBahan = function ($b, $porsi) {
                    $gram = $b->gramScaled($porsi);
                    $urt = $b->urtScaled($porsi);

                    $ukuran = null;
                    if ($gram !== null && $urt !== null) {
                        $ukuran = rtrim(rtrim(number_format($gram, 1), '0'), '.') . ' g / ' . $urt;
                    } elseif ($gram !== null) {
                        $ukuran = rtrim(rtrim(number_format($gram, 1), '0'), '.') . ' g';
                    } elseif ($urt !== null) {
                        $ukuran = $urt;
                    }

                    // Natrium/Kalium tersimpan sebagai nilai per 1 porsi — ikut
                    // diskalakan sesuai jumlah porsi bahan ini, sama seperti gram.
                    $gizi = [];
                    if ($b->natrium_mg !== null) {
                        $gizi[] = 'Na ' . number_format($b->natrium_mg * $porsi, 0) . 'mg';
                    }
                    if ($b->kalium_mg !== null) {
                        $gizi[] = 'K ' . number_format($b->kalium_mg * $porsi, 0) . 'mg';
                    }

                    $keterangan = array_filter([$ukuran, $gizi ? implode(', ', $gizi) : null]);

                    if (empty($keterangan)) {
                        return $b->nama;
                    }

                    return "{$b->nama} (" . implode('; ', $keterangan) . ')';
                };

                // Kombinasi bahan (opsional, khusus waktu makan utama — lihat
                // Perencanaan::bahanPorsiUntuk()): kalau nutrisionis sudah
                // membagi porsi golongan ini ke beberapa bahan sekaligus,
                // tampilkan tiap bahan dgn porsinya masing-masing digabung "+"
                // (kombinasi, bukan pilih salah satu). Kalau belum diisi sama
                // sekali, perilakunya PERSIS seperti sebelumnya ("/", porsi
                // penuh per bahan, pilih salah satu) — tidak mengubah data lama.
                $bahanTeksUntukGolongan = function ($golongan, $waktuId, $porsiPenuh, $slotIndex) use ($perencanaan, $pasienModifikasiDietIds, $cocokPilihan, $formatBahan) {
                    $eligible = $golongan->bahans
                        ->filter(fn ($b) => $b->cocokUntukWaktu($waktuId))
                        ->filter(fn ($b) => $b->cocokUntukModifikasiDiet($pasienModifikasiDietIds))
                        ->filter(fn ($b) => $cocokPilihan($slotIndex, $golongan->id, $b->id));

                    $splitPorsi = $perencanaan->bahanPorsiUntuk($slotIndex, $golongan->id);
                    if (!empty($splitPorsi)) {
                        return $eligible
                            ->filter(fn ($b) => isset($splitPorsi[$b->id]))
                            ->map(fn ($b) => $formatBahan($b, $splitPorsi[$b->id]))
                            ->implode(' + ');
                    }

                    return $eligible->map(fn ($b) => $formatBahan($b, $porsiPenuh))->implode(' / ');
                };
            @endphp

            @foreach ($perencanaan->slots as $index => $slot)
                @php
                    $waktuId = $slot['waktu_makan_id'] ?? null;
                    $tipeSlot = ($waktuId ? $waktuMakans->get($waktuId)?->tipe : null) ?? 'utama';
                    $porsiSlot = [];
                    foreach ($golongans->sortBy('urutan') as $golongan) {
                        $jumlahPorsi = (float) ($perencanaan->porsi[$golongan->id][$index] ?? 0);
                        if ($jumlahPorsi > 0) {
                            $porsiSlot[] = ['golongan' => $golongan, 'porsi' => $jumlahPorsi];
                        }
                    }

                @endphp

                @if (count($porsiSlot) > 0)
                    <div class="slot-card">
                        <div class="slot-header">
                            <span>{{ $slot['nama'] }}</span>
                            <span class="jam">{{ $slot['jam'] ?? '' }}</span>
                        </div>
                        <div class="slot-body">
                            @if ($tipeSlot === 'selingan')
                                @php
                                    $camilanTeks = collect($porsiSlot)
                                        ->flatMap(fn ($entry) => $entry['golongan']->bahans
                                            ->filter(fn ($b) => $b->cocokUntukWaktu($waktuId))
                                            ->filter(fn ($b) => $b->cocokUntukModifikasiDiet($pasienModifikasiDietIds))
                                            ->filter(fn ($b) => $cocokPilihan($index, $entry['golongan']->id, $b->id))
                                            ->map(fn ($b) => $formatBahan($b, $entry['porsi'])))
                                        ->implode(' / ');
                                    $override = $perencanaan->teksOverrideUntuk($index, 'camilan');
                                    $tampil = $override ?? $camilanTeks;
                                @endphp
                                <div class="kategori-row" style="flex-direction:column;">
                                    <div style="display:flex;gap:12px;align-items:flex-start;">
                                        <span class="chip">Camilan</span>
                                        <span
                                            class="kategori-isi{{ $tampil === '' ? ' kategori-kosong' : '' }}{{ $override !== null ? ' teks-override' : '' }}"
                                            contenteditable="true"
                                            data-slot="{{ $index }}"
                                            data-key="camilan"
                                            data-placeholder="Belum ada bahan makanan yang dipilih"
                                            data-auto-teks="{{ $camilanTeks }}"
                                        >{{ $tampil !== '' ? $tampil : '' }}</span>
                                    </div>
                                    <div class="auto-baris no-print" style="{{ $override === null ? 'display:none;' : '' }}">
                                        <b>Rekomendasi otomatis:</b> <span>{{ $camilanTeks !== '' ? $camilanTeks : 'Belum ada bahan makanan yang dipilih' }}</span>
                                        <button type="button" class="btn-reset-teks" onclick="resetTeksOverride(this)">↺ Pakai ini</button>
                                    </div>
                                </div>
                            @else
                                @foreach ($porsiSlot as $entry)
                                    @php
                                        $golongan = $entry['golongan'];
                                        $porsi = $entry['porsi'];
                                        $bahanTeks = $bahanTeksUntukGolongan($golongan, $waktuId, $porsi, $index);
                                        $override = $perencanaan->teksOverrideUntuk($index, $golongan->id);
                                        $tampil = $override ?? $bahanTeks;
                                    @endphp
                                    <div class="kategori-row" style="flex-direction:column;">
                                        <div style="display:flex;gap:12px;align-items:flex-start;">
                                            <span class="chip">{{ $golongan->label_output }}{{ $golongan->sub ? ' — '.$golongan->sub : '' }}</span>
                                            <span
                                                class="kategori-isi{{ $tampil === '' ? ' kategori-kosong' : '' }}{{ $override !== null ? ' teks-override' : '' }}"
                                                contenteditable="true"
                                                data-slot="{{ $index }}"
                                                data-key="{{ $golongan->id }}"
                                                data-placeholder="Belum ada bahan makanan yang dipilih"
                                                data-auto-teks="{{ $bahanTeks }}"
                                            >{{ $tampil !== '' ? $tampil : '' }}</span>
                                        </div>
                                        <div class="auto-baris no-print" style="{{ $override === null ? 'display:none;' : '' }}">
                                            <b>Rekomendasi otomatis:</b> <span>{{ $bahanTeks !== '' ? $bahanTeks : 'Belum ada bahan makanan yang dipilih' }}</span>
                                            <button type="button" class="btn-reset-teks" onclick="resetTeksOverride(this)">↺ Pakai ini</button>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endif
            @endforeach

            <div class="keterangan-kecil">
                Tanda "/" berarti pilih salah satu (pilihan dalam satu baris bernilai gizi setara). Tanda "+" berarti dikombinasikan sekaligus sesuai porsi yang tertulis pada masing-masing.
            </div>

            @if ($edukasiTerpilih->isNotEmpty() || $perencanaan->catatan)
                <div class="note-box" style="margin-top:16px;">
                    <div class="title">Catatan / Edukasi</div>
                    @if ($edukasiTerpilih->isNotEmpty())
                        <ul>
                            @foreach ($edukasiTerpilih as $edukasi)
                                <li>{{ $edukasi->teks }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @if ($perencanaan->catatan)
                        <div style="margin-top:8px;">{{ $perencanaan->catatan }}</div>
                    @endif
                </div>
            @endif
        </div>

        @if ($lokasiPraktiks->isNotEmpty())
            <div class="footer">
                @foreach ($lokasiPraktiks as $lokasi)
                    <div class="kolom">
                        <b>{{ $lokasi->nama }}</b>
                        {{ $lokasi->alamat }}<br>
                        {{ $lokasi->jadwal }}
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script>
        const CSRF_TOKEN = @json(csrf_token());
        const TEKS_OVERRIDE_URL = @json(route('perencanaan.teks-override', $perencanaan));

        // Simpan otomatis saat dokter selesai mengetik ulang satu baris (blur),
        // bukan tiap ketukan — supaya tidak spam request tiap huruf. Baris
        // dikosongkan (select-all + hapus) berarti "kembali ke rekomendasi
        // otomatis" (lihat PerencanaanController::updateTeksOverride()).
        document.querySelectorAll('.kategori-isi[contenteditable="true"]').forEach(el => {
            let teksSaatFokus = el.textContent;

            el.addEventListener('focus', () => {
                teksSaatFokus = el.textContent;
            });

            el.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') { e.preventDefault(); el.blur(); }
            });

            el.addEventListener('blur', () => {
                let teksBaru = el.textContent.trim();
                if (teksBaru === teksSaatFokus.trim()) return;

                // Dikosongkan total = "kembali ke rekomendasi otomatis" (bukan
                // benar-benar simpan baris kosong) — konsisten dgn tombol "Pakai ini".
                if (teksBaru === '') {
                    teksBaru = el.dataset.autoTeks || '';
                    el.textContent = teksBaru;
                }

                simpanTeksOverride(el, teksBaru);
            });
        });

        // Promise fetch-nya DISIMPAN di elemen (span._savePromise), bukan cuma
        // di-.catch() di sini — supaya cetakSetelahTersimpan() di bawah bisa
        // ikut menunggu (Promise.all) request ini selesai sebelum benar-benar
        // memanggil window.print(), supaya PDF/kertas yang keluar dijamin sama
        // persis dengan yang tersimpan di database (bukan race condition).
        function simpanTeksOverride(span, teksBaru) {
            const overridden = teksBaru !== span.dataset.autoTeks;

            const promise = fetch(TEKS_OVERRIDE_URL, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                },
                body: JSON.stringify({
                    slot_index: span.dataset.slot,
                    key: span.dataset.key,
                    teks: overridden ? teksBaru : '',
                }),
            })
            .then(res => {
                if (!res.ok) throw new Error();
                span.classList.toggle('teks-override', overridden);
                span.classList.toggle('kategori-kosong', teksBaru === '');
                const autoBaris = span.closest('.kategori-row').querySelector('.auto-baris');
                if (autoBaris) autoBaris.style.display = overridden ? '' : 'none';
            });

            span._savePromise = promise;
            promise.catch(() => alert('Gagal menyimpan perubahan teks. Periksa koneksi lalu coba lagi.'));

            return promise;
        }

        // Tombol "↺ Pakai ini" di bawah baris yang sudah diedit manual — kembali
        // ke rekomendasi otomatis TERKINI (bukan versi lama), sekaligus hapus
        // override-nya di server supaya konsisten kalau dibuka lagi nanti.
        function resetTeksOverride(btn) {
            const span = btn.closest('.kategori-row').querySelector('.kategori-isi');
            span.textContent = span.dataset.autoTeks || '';
            simpanTeksOverride(span, span.textContent);
        }

        // Dipanggil sebelum window.print() (tombol Cetak/Simpan PDF) — pastikan
        // baris yang lagi diketik ikut ke-blur (memicu simpan), lalu TUNGGU
        // semua request simpan yang sedang berjalan sampai selesai. Kalau ada
        // yang gagal, cetak DIBATALKAN — supaya tidak ada kemungkinan yang
        // dicetak/PDF berbeda dari yang tersimpan di database.
        async function simpanSemuaSebelumCetak() {
            const semuaBaris = Array.from(document.querySelectorAll('.kategori-isi[contenteditable="true"]'));

            semuaBaris.forEach(el => {
                if (document.activeElement === el) el.blur();
            });

            const pending = semuaBaris.map(el => el._savePromise).filter(Boolean);
            await Promise.all(pending);
        }

        async function cetakSetelahTersimpan(btn) {
            const label = btn.textContent;
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';

            try {
                await simpanSemuaSebelumCetak();
                window.print();
            } catch (e) {
                alert('Ada perubahan teks yang GAGAL tersimpan ke database. Cetak dibatalkan supaya isi PDF/kertas tidak berbeda dari data tersimpan — periksa koneksi lalu coba lagi.');
            } finally {
                btn.disabled = false;
                btn.textContent = label;
            }
        }

        // Jaga-jaga kalau dokter langsung Ctrl+P / menu Print browser sesudah
        // ketik tanpa klik ke tempat lain dulu — paksa blur dulu (memicu
        // autosave di atas) sebelum dialog cetak benar-benar muncul.
        window.addEventListener('beforeprint', () => {
            if (document.activeElement?.matches?.('.kategori-isi[contenteditable="true"]')) {
                document.activeElement.blur();
            }
        });
    </script>
</body>
</html>
