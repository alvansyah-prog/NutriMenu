@extends('layouts.app')

@section('title', 'Template Porsi')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div class="card-title" style="margin:0;">Template Jumlah Porsi</div>
            <button class="btn" onclick="openTemplateModal()">+ Tambah Template</button>
        </div>
        <div class="form-hint" style="margin-bottom:14px;">
            Template ini bisa dipakai di Langkah 3 wizard Perencanaan Menu untuk mengisi Total Porsi tiap golongan secara otomatis.
            Template tanpa <b>Kategori</b> (kategori kosong / "Umum") akan otomatis dipilih sistem berdasarkan kalori terdekat.
            Template dengan Kategori tertentu (mis. "Diabetes Melitus", "Ginjal") <b>tidak pernah dipilih otomatis</b> — hanya dipakai kalau dipilih manual lewat dropdown di wizard, supaya tidak salah pasang ke pasien yang diagnosisnya berbeda.
        </div>

        @if ($templates->isEmpty())
            <div class="empty-state">Belum ada template porsi. Tambahkan sesuai acuan jumlah porsi per level kalori.</div>
        @else
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Nama Template</th>
                        <th>Kalori Acuan</th>
                        <th>Protein Acuan</th>
                        <th>Kategori</th>
                        <th>Golongan Terisi</th>
                        <th style="width:70px;">Aktif</th>
                        <th style="width:160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($templates as $template)
                        <tr>
                            <td>{{ $template->nama }}</td>
                            <td>{{ $template->kalori_acuan ? number_format($template->kalori_acuan, 0).' kkal' : '-' }}</td>
                            <td>{{ $template->protein_acuan ? number_format($template->protein_acuan, 1).' g' : '-' }}</td>
                            <td>
                                @if ($template->kategori)
                                    <span class="badge badge-gray">{{ $template->kategori }}</span>
                                @else
                                    <span class="badge badge-green">Umum (otomatis)</span>
                                @endif
                            </td>
                            <td>{{ count($template->porsi_per_golongan ?? []) }} golongan</td>
                            <td>
                                <form method="POST" action="{{ route('template-porsi.toggle', $template) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="badge {{ $template->aktif ? 'badge-green' : 'badge-gray' }}" style="border:none;cursor:pointer;">
                                        {{ $template->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <button class="btn btn-outline btn-sm" onclick="openTemplateModal({{ \Illuminate\Support\Js::from($template) }})">Ubah</button>
                                <form method="POST" action="{{ route('template-porsi.destroy', $template) }}" style="display:inline;" onsubmit="return confirm('Hapus template {{ $template->nama }}?');">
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

    <div class="modal-overlay" id="templateModal">
        <div class="modal-box" style="max-width:640px;">
            <h2 id="templateModalTitle">Tambah Template Porsi</h2>
            <form method="POST" id="templateForm" action="{{ route('template-porsi.store') }}">
                @csrf
                <input type="hidden" name="_method" id="templateMethod" value="POST">

                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Template</label>
                        <input type="text" class="form-control" name="nama" id="t_nama" placeholder="mis. Template 1500 kkal" required>
                    </div>
                    <div class="form-group">
                        <label>Kalori Acuan (opsional)</label>
                        <input type="number" step="1" class="form-control" name="kalori_acuan" id="t_kalori_acuan" placeholder="mis. 1500">
                    </div>
                    <div class="form-group">
                        <label>Protein Acuan (opsional)</label>
                        <input type="number" step="0.1" class="form-control" name="protein_acuan" id="t_protein_acuan" placeholder="mis. 60">
                        <div class="form-hint">Isi supaya template dengan kalori sama tapi kebutuhan protein berbeda tidak otomatis tertukar.</div>
                    </div>
                    <div class="form-group">
                        <label>Kategori/Diagnosis (opsional)</label>
                        <input type="text" class="form-control" name="kategori" id="t_kategori" placeholder="mis. Diabetes Melitus">
                        <div class="form-hint">Kosongkan untuk template umum (bisa dipilih otomatis oleh sistem). Diisi kalau template ini khusus untuk diagnosis tertentu — jadi tidak akan pernah dipasang otomatis, harus dipilih manual di wizard.</div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Jumlah Porsi per Golongan</label>
                    <table class="tbl">
                        <thead>
                            <tr><th>Golongan</th><th style="width:140px;">Jumlah Porsi</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($golongans as $golongan)
                                <tr>
                                    <td>{{ $golongan->nama_lengkap }}</td>
                                    <td>
                                        <input type="number" step="0.5" min="0" class="form-control t-porsi-input" data-golongan-id="{{ $golongan->id }}" name="porsi[{{ $golongan->id }}]">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="form-group checkbox-row">
                    <input type="checkbox" name="aktif" id="t_aktif" checked>
                    <label for="t_aktif" style="margin:0;">Aktif</label>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeTemplateModal()">Batal</button>
                    <button type="submit" class="btn">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const TEMPLATE_STORE_URL = @json(route('template-porsi.store'));
        const TEMPLATE_UPDATE_URL_BASE = @json(route('template-porsi.index'));

        function openTemplateModal(item) {
            const form = document.getElementById('templateForm');
            form.reset();
            document.querySelectorAll('.t-porsi-input').forEach(el => el.value = '');

            if (item && item.id) {
                document.getElementById('templateModalTitle').textContent = 'Ubah Template Porsi';
                form.action = TEMPLATE_UPDATE_URL_BASE + '/' + item.id;
                document.getElementById('templateMethod').value = 'PATCH';
                document.getElementById('t_nama').value = item.nama ?? '';
                document.getElementById('t_kalori_acuan').value = item.kalori_acuan ?? '';
                document.getElementById('t_protein_acuan').value = item.protein_acuan ?? '';
                document.getElementById('t_kategori').value = item.kategori ?? '';
                document.getElementById('t_aktif').checked = !!item.aktif;

                const porsi = item.porsi_per_golongan || {};
                document.querySelectorAll('.t-porsi-input').forEach(el => {
                    const gid = el.dataset.golonganId;
                    el.value = porsi[gid] ?? '';
                });
            } else {
                document.getElementById('templateModalTitle').textContent = 'Tambah Template Porsi';
                form.action = TEMPLATE_STORE_URL;
                document.getElementById('templateMethod').value = 'POST';
                document.getElementById('t_aktif').checked = true;
            }

            document.getElementById('templateModal').classList.add('show');
        }

        function closeTemplateModal() {
            document.getElementById('templateModal').classList.remove('show');
        }

        document.getElementById('templateModal').addEventListener('click', function (e) {
            if (e.target === this) closeTemplateModal();
        });
    </script>
@endsection
