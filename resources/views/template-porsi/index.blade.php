@extends('layouts.app')

@section('title', 'Template Porsi')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div class="card-title" style="margin:0;">Template Jumlah Porsi</div>
            <div>
                <button class="btn btn-outline" onclick="openBulkTemplateModal()">+ Tambah Banyak Sekaligus</button>
                <button class="btn" onclick="openTemplateModal()">+ Tambah Template</button>
            </div>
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

    <div class="modal-overlay" id="bulkTemplateModal">
        <div class="modal-box" style="max-width:96vw;width:1100px;">
            <h2>Tambah Banyak Template Porsi Sekaligus</h2>
            <div class="form-hint" style="margin-bottom:12px;">
                Cocok untuk memasukkan cepat satu seri kalori standar (mis. 1100-3000 kkal) dari sumber Kemenkes/buku diet yang Anda punya.
                Baris yang Nama-nya dibiarkan kosong akan dilewati (tidak tersimpan).
            </div>
            <form method="POST" action="{{ route('template-porsi.bulk-store') }}">
                @csrf
                <div style="overflow-x:auto;">
                    <table class="tbl" style="min-width:900px;">
                        <thead>
                            <tr>
                                <th style="min-width:180px;">Nama Template</th>
                                <th style="min-width:100px;">Kalori Acuan</th>
                                <th style="min-width:100px;">Protein Acuan</th>
                                <th style="min-width:140px;">Kategori</th>
                                @foreach ($golongans as $golongan)
                                    <th style="min-width:70px;" title="{{ $golongan->nama_lengkap }}">{{ $golongan->nama }}</th>
                                @endforeach
                                <th style="width:60px;"></th>
                            </tr>
                        </thead>
                        <tbody id="bulkRowsBody"></tbody>
                    </table>
                </div>

                <template id="bulkRowTemplate">
                    <tr>
                        <td><input type="text" class="form-control" name="rows[__INDEX__][nama]" placeholder="mis. Diet 1700 kkal"></td>
                        <td><input type="number" step="1" min="0" class="form-control" name="rows[__INDEX__][kalori_acuan]"></td>
                        <td><input type="number" step="0.1" min="0" class="form-control" name="rows[__INDEX__][protein_acuan]"></td>
                        <td><input type="text" class="form-control" name="rows[__INDEX__][kategori]" placeholder="opsional"></td>
                        @foreach ($golongans as $golongan)
                            <td><input type="number" step="0.5" min="0" class="form-control" name="rows[__INDEX__][porsi][{{ $golongan->id }}]" title="{{ $golongan->nama_lengkap }}"></td>
                        @endforeach
                        <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()">Hapus</button></td>
                    </tr>
                </template>

                <div class="modal-actions" style="justify-content:space-between;">
                    <button type="button" class="btn btn-outline btn-sm" onclick="bulkAddRow()">+ Tambah Baris</button>
                    <div>
                        <button type="button" class="btn btn-secondary" onclick="closeBulkTemplateModal()">Batal</button>
                        <button type="submit" class="btn">Simpan Semua</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        let bulkRowIndex = 0;

        function bulkAddRow() {
            const tpl = document.getElementById('bulkRowTemplate');
            const html = tpl.innerHTML.split('__INDEX__').join(bulkRowIndex++);
            document.getElementById('bulkRowsBody').insertAdjacentHTML('beforeend', html);
        }

        function openBulkTemplateModal() {
            document.getElementById('bulkRowsBody').innerHTML = '';
            bulkRowIndex = 0;
            for (let i = 0; i < 3; i++) bulkAddRow();
            document.getElementById('bulkTemplateModal').classList.add('show');
        }

        function closeBulkTemplateModal() {
            document.getElementById('bulkTemplateModal').classList.remove('show');
        }

        document.getElementById('bulkTemplateModal').addEventListener('click', function (e) {
            if (e.target === this) closeBulkTemplateModal();
        });
    </script>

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
