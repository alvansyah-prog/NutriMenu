@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
    <div class="card">
        <div class="card-title">Identitas Dokter</div>
        <form method="POST" action="{{ route('pengaturan.update') }}">
            @csrf
            <div class="form-group">
                <label>Nama Dokter</label>
                <input type="text" class="form-control" name="nama_dokter" value="{{ old('nama_dokter', $pengaturan['nama_dokter']) }}" required>
            </div>
            <div class="form-group">
                <label>Gelar / Subtitle</label>
                <input type="text" class="form-control" name="gelar_sub" value="{{ old('gelar_sub', $pengaturan['gelar_sub']) }}" placeholder="mis. Spesialis Gizi Klinik">
            </div>
            <div class="form-group">
                <label>Teks Default Cairan</label>
                <input type="text" class="form-control" name="cairan_default" value="{{ old('cairan_default', $pengaturan['cairan_default']) }}" placeholder="mis. 1,5-2 liter/hari">
            </div>

            <hr style="border:none;border-top:1px solid var(--border);margin:18px 0;">
            <div class="form-hint" style="margin-bottom:10px;">
                <strong>Batas Anjuran Elektrolit &amp; Kolesterol Harian (umum)</strong><br>
                Dipakai untuk menyimpulkan Sesuai/Berlebih/Kurang di halaman Hasil Food Recall. Kosongkan salah satu kalau tidak ingin dinilai (mis. tidak isi Kalium kalau tidak relevan untuk pasien pada umumnya).
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Natrium Maksimal (mg/hari)</label>
                    <input type="number" step="1" min="0" class="form-control" name="natrium_maks_mg" value="{{ old('natrium_maks_mg', $pengaturan['natrium_maks_mg']) }}" placeholder="mis. 2000">
                </div>
                <div class="form-group">
                    <label>Kalium Minimal (mg/hari)</label>
                    <input type="number" step="1" min="0" class="form-control" name="kalium_min_mg" value="{{ old('kalium_min_mg', $pengaturan['kalium_min_mg']) }}" placeholder="mis. 4700">
                </div>
                <div class="form-group">
                    <label>Kalium Maksimal (mg/hari)</label>
                    <input type="number" step="1" min="0" class="form-control" name="kalium_maks_mg" value="{{ old('kalium_maks_mg', $pengaturan['kalium_maks_mg']) }}" placeholder="mis. kosongkan kalau tidak ada batas atas">
                </div>
                <div class="form-group">
                    <label>Kolesterol Maksimal (mg/hari)</label>
                    <input type="number" step="1" min="0" class="form-control" name="kolesterol_maks_mg" value="{{ old('kolesterol_maks_mg', $pengaturan['kolesterol_maks_mg']) }}" placeholder="mis. 300">
                </div>
            </div>

            <button type="submit" class="btn">Simpan Pengaturan</button>
        </form>
    </div>

    <div class="card">
        <div class="toolbar">
            <div class="card-title" style="margin:0;">Kategori BMI</div>
            <button class="btn" onclick="openBmiModal()">+ Tambah Kategori</button>
        </div>
        <p class="form-hint">Urutkan dari BMI terendah. Isi "Batas Atas" dengan nilai BMI di bawahnya untuk kategori tersebut; kosongkan pada kategori tertinggi (berlaku untuk BMI di atas semua batas lain).</p>

        @if ($bmiKategoris->isEmpty())
            <div class="empty-state">Belum ada kategori BMI.</div>
        @else
            <table class="tbl">
                <thead>
                    <tr><th>Berlaku Untuk</th><th>Label</th><th style="width:140px;">Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($bmiKategoris as $kategori)
                        <tr>
                            <td>{{ $kategori->batas_atas !== null ? '< '.rtrim(rtrim(number_format($kategori->batas_atas, 1), '0'), '.') : 'dan seterusnya' }}</td>
                            <td>{{ $kategori->label }}</td>
                            <td>
                                <button class="btn btn-outline btn-sm" onclick="openBmiModal({{ \Illuminate\Support\Js::from($kategori) }})">Ubah</button>
                                <form method="POST" action="{{ route('pengaturan.bmi-kategori.destroy', $kategori) }}" style="display:inline;" onsubmit="return confirm('Hapus kategori BMI ini?');">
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

    <div class="card">
        <div class="toolbar">
            <div class="card-title" style="margin:0;">Lokasi Praktik</div>
            <button class="btn" onclick="openLokasiModal()">+ Tambah Lokasi</button>
        </div>

        @if ($lokasiPraktiks->isEmpty())
            <div class="empty-state">Belum ada lokasi praktik.</div>
        @else
            <table class="tbl">
                <thead>
                    <tr><th>Nama</th><th>Alamat</th><th>Jadwal</th><th style="width:70px;">Aktif</th><th style="width:160px;">Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($lokasiPraktiks as $lokasi)
                        <tr>
                            <td>{{ $lokasi->nama }}</td>
                            <td>{{ $lokasi->alamat ?? '-' }}</td>
                            <td>{{ $lokasi->jadwal ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $lokasi->aktif ? 'badge-green' : 'badge-gray' }}">{{ $lokasi->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                            </td>
                            <td>
                                <button class="btn btn-outline btn-sm" onclick="openLokasiModal({{ \Illuminate\Support\Js::from($lokasi) }})">Ubah</button>
                                <form method="POST" action="{{ route('pengaturan.lokasi.destroy', $lokasi) }}" style="display:inline;" onsubmit="return confirm('Hapus lokasi praktik ini?');">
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

    <div class="modal-overlay" id="lokasiModal">
        <div class="modal-box">
            <h2 id="lokasiModalTitle">Tambah Lokasi Praktik</h2>
            <form method="POST" id="lokasiForm" action="{{ route('pengaturan.lokasi.store') }}">
                @csrf
                <input type="hidden" name="_method" id="lokasiMethod" value="POST">

                <div class="form-group">
                    <label>Nama Lokasi</label>
                    <input type="text" class="form-control" name="nama" id="l_nama" required>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" class="form-control" name="alamat" id="l_alamat">
                </div>
                <div class="form-group">
                    <label>Jadwal</label>
                    <input type="text" class="form-control" name="jadwal" id="l_jadwal" placeholder="mis. Senin-Jumat 08.00-10.00">
                </div>
                <div class="form-group checkbox-row" id="l_aktif_wrap" style="display:none;">
                    <input type="checkbox" name="aktif" id="l_aktif" checked>
                    <label for="l_aktif" style="margin:0;">Aktif</label>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeLokasiModal()">Batal</button>
                    <button type="submit" class="btn">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="bmiModal">
        <div class="modal-box">
            <h2 id="bmiModalTitle">Tambah Kategori BMI</h2>
            <form method="POST" id="bmiForm" action="{{ route('pengaturan.bmi-kategori.store') }}">
                @csrf
                <input type="hidden" name="_method" id="bmiMethod" value="POST">

                <div class="form-group">
                    <label>Batas Atas BMI (kosongkan untuk kategori tertinggi)</label>
                    <input type="number" step="0.1" min="0" class="form-control" name="batas_atas" id="b_batas_atas" placeholder="mis. 23">
                </div>
                <div class="form-group">
                    <label>Label Kategori</label>
                    <input type="text" class="form-control" name="label" id="b_label" placeholder="mis. Normal" required>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeBmiModal()">Batal</button>
                    <button type="submit" class="btn">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const BMI_STORE_URL = @json(route('pengaturan.bmi-kategori.store'));

        function openBmiModal(item) {
            const form = document.getElementById('bmiForm');
            form.reset();

            if (item && item.id) {
                document.getElementById('bmiModalTitle').textContent = 'Ubah Kategori BMI';
                form.action = '{{ url('pengaturan/bmi-kategori') }}/' + item.id;
                document.getElementById('bmiMethod').value = 'PATCH';
                document.getElementById('b_batas_atas').value = item.batas_atas ?? '';
                document.getElementById('b_label').value = item.label ?? '';
            } else {
                document.getElementById('bmiModalTitle').textContent = 'Tambah Kategori BMI';
                form.action = BMI_STORE_URL;
                document.getElementById('bmiMethod').value = 'POST';
            }

            document.getElementById('bmiModal').classList.add('show');
        }

        function closeBmiModal() {
            document.getElementById('bmiModal').classList.remove('show');
        }

        document.getElementById('bmiModal').addEventListener('click', function (e) {
            if (e.target === this) closeBmiModal();
        });
    </script>

    <script>
        const LOKASI_STORE_URL = @json(route('pengaturan.lokasi.store'));
        const LOKASI_UPDATE_URL_BASE = @json(route('pengaturan.index'));

        function openLokasiModal(item) {
            const form = document.getElementById('lokasiForm');
            form.reset();

            if (item && item.id) {
                document.getElementById('lokasiModalTitle').textContent = 'Ubah Lokasi Praktik';
                form.action = '{{ url('pengaturan/lokasi') }}/' + item.id;
                document.getElementById('lokasiMethod').value = 'PATCH';
                document.getElementById('l_nama').value = item.nama ?? '';
                document.getElementById('l_alamat').value = item.alamat ?? '';
                document.getElementById('l_jadwal').value = item.jadwal ?? '';
                document.getElementById('l_aktif').checked = !!item.aktif;
                document.getElementById('l_aktif_wrap').style.display = 'flex';
            } else {
                document.getElementById('lokasiModalTitle').textContent = 'Tambah Lokasi Praktik';
                form.action = LOKASI_STORE_URL;
                document.getElementById('lokasiMethod').value = 'POST';
                document.getElementById('l_aktif_wrap').style.display = 'none';
            }

            document.getElementById('lokasiModal').classList.add('show');
        }

        function closeLokasiModal() {
            document.getElementById('lokasiModal').classList.remove('show');
        }

        document.getElementById('lokasiModal').addEventListener('click', function (e) {
            if (e.target === this) closeLokasiModal();
        });
    </script>
@endsection
