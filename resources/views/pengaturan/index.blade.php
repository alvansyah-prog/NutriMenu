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
            <button type="submit" class="btn">Simpan Pengaturan</button>
        </form>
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
