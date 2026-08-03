@extends('layouts.app')

@section('title', 'Pasien')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div class="card-title" style="margin:0;">Daftar Pasien</div>
            <button class="btn" onclick="openPasienModal()">+ Tambah Pasien</button>
        </div>

        @if ($pasiens->isEmpty())
            <div class="empty-state">Belum ada data pasien.</div>
        @else
            <input type="text" class="form-control table-search" placeholder="Cari pasien..." oninput="filterTableRows(this, '#pasienTable')">
            <table class="tbl" id="pasienTable">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Usia</th>
                        <th>JK</th>
                        <th>BB/TB</th>
                        <th>BMI</th>
                        <th>BB Ideal</th>
                        <th>BB Adjusted</th>
                        <th>Diagnosis</th>
                        <th>Kategori Diagnosis Gizi</th>
                        <th>Modifikasi Diet</th>
                        <th style="width:260px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pasiens as $pasien)
                        <tr>
                            <td>{{ $pasien->nama }}</td>
                            <td>{{ $pasien->usia }} th</td>
                            <td>{{ $pasien->jenis_kelamin }}</td>
                            <td>{{ $pasien->bb ?? '-' }} kg / {{ $pasien->tb ?? '-' }} cm</td>
                            <td>
                                @if ($pasien->bmi !== null)
                                    <span class="badge badge-green">{{ number_format($pasien->bmi, 1) }}</span>
                                    <div class="form-hint">{{ $pasien->bmi_kategori }}</div>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $pasien->bb_ideal !== null ? number_format($pasien->bb_ideal, 1).' kg' : '-' }}</td>
                            <td>{{ $pasien->bb_adjusted !== null ? number_format($pasien->bb_adjusted, 1).' kg' : '-' }}</td>
                            <td>{{ $pasien->diagnosis ?? '-' }}</td>
                            <td>
                                @forelse ($pasien->kategoriDiagnosisGizis as $kategori)
                                    <span class="badge badge-gray">{{ $kategori->nama }}</span>
                                @empty
                                    -
                                @endforelse
                            </td>
                            <td>
                                @forelse ($pasien->modifikasiDiets as $modifikasi)
                                    <span class="badge badge-gray">{{ $modifikasi->nama }}</span>
                                @empty
                                    -
                                @endforelse
                            </td>
                            <td>
                                <a href="{{ route('perencanaan.create', ['pasien_id' => $pasien->id]) }}" class="btn btn-sm">Buat Perencanaan</a>
                                <button class="btn btn-outline btn-sm" onclick="openPasienModal({{ \Illuminate\Support\Js::from($pasien) }})">Ubah</button>
                                <form method="POST" action="{{ route('pasien.destroy', $pasien) }}" style="display:inline;" onsubmit="return confirm('Hapus data pasien {{ $pasien->nama }}?');">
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

    <div class="modal-overlay" id="pasienModal">
        <div class="modal-box">
            <h2 id="pasienModalTitle">Tambah Pasien</h2>
            <form method="POST" id="pasienForm" action="{{ route('pasien.store') }}">
                @csrf
                <input type="hidden" name="_method" id="pasienMethod" value="POST">

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" class="form-control" name="nama" id="p_nama" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Usia (tahun)</label>
                        <input type="number" class="form-control" name="usia" id="p_usia" min="0" max="150" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select class="form-control" name="jenis_kelamin" id="p_jk" required>
                            <option value="P">Perempuan</option>
                            <option value="L">Laki-laki</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Berat Badan (kg)</label>
                        <input type="number" step="0.1" class="form-control" name="bb" id="p_bb" oninput="hitungBmiLive()">
                    </div>
                    <div class="form-group">
                        <label>Tinggi Badan (cm)</label>
                        <input type="number" step="0.1" class="form-control" name="tb" id="p_tb" oninput="hitungBmiLive()">
                    </div>
                </div>

                <div id="bmiPreview" style="display:none;background:var(--hijau-light);border-radius:8px;padding:10px 14px;margin-bottom:14px;font-size:13.5px;">
                    <strong>BMI: <span id="bmi_val"></span></strong> (<span id="bmi_kat"></span>) &nbsp;|&nbsp;
                    BB Ideal: <span id="bbi_val"></span> kg &nbsp;|&nbsp;
                    BB Adjusted: <span id="bba_val"></span> kg
                </div>

                <div class="form-group">
                    <label>Diagnosis</label>
                    <input type="text" class="form-control" name="diagnosis" id="p_diagnosis" placeholder="mis. Diabetes Melitus Tipe 2">
                </div>

                <div class="form-group">
                    <label>Kategori Diagnosis Gizi</label>
                    <div id="p_kategori_diagnosis" style="max-height:220px;overflow-y:auto;border:1px solid var(--border);border-radius:8px;padding:10px 12px;">
                        @forelse ($kategoriDiagnosisGizis->groupBy('kelompok') as $kelompok => $items)
                            <div style="font-size:11.5px;font-weight:700;text-transform:uppercase;opacity:.6;margin:8px 0 4px;">{{ $kelompok ?: 'Lainnya' }}</div>
                            <div style="display:flex;flex-wrap:wrap;gap:10px;">
                                @foreach ($items as $kategori)
                                    <label class="checkbox-row" style="font-weight:400;font-size:13.5px;">
                                        <input type="checkbox" name="kategori_diagnosis_gizi_ids[]" value="{{ $kategori->id }}">
                                        {{ $kategori->nama }}
                                    </label>
                                @endforeach
                            </div>
                        @empty
                            <span class="form-hint">Belum ada Kategori Diagnosis Gizi — tambahkan dulu lewat Master Data &rarr; Kategori Diagnosis Gizi.</span>
                        @endforelse
                    </div>
                    <div class="form-hint">Bisa dicentang lebih dari satu (mis. Diabetes Melitus + Gagal Ginjal) — dipakai sebagai rujukan otomatis Protein di wizard Perencanaan Menu.</div>
                </div>

                <div class="form-group">
                    <label>Modifikasi Diet</label>
                    <div id="p_modifikasi_diet" style="max-height:180px;overflow-y:auto;border:1px solid var(--border);border-radius:8px;padding:10px 12px;display:flex;flex-wrap:wrap;gap:10px;">
                        @forelse ($modifikasiDiets as $modifikasi)
                            <label class="checkbox-row" style="font-weight:400;font-size:13.5px;">
                                <input type="checkbox" name="modifikasi_diet_ids[]" value="{{ $modifikasi->id }}">
                                {{ $modifikasi->nama }}
                            </label>
                        @empty
                            <span class="form-hint">Belum ada Modifikasi Diet — tambahkan dulu lewat Master Data &rarr; Modifikasi Diet.</span>
                        @endforelse
                    </div>
                    <div class="form-hint">Label pembatasan makanan (Rendah Garam, Rendah Purin, dll) — bisa gabung dengan Kategori Diagnosis Gizi di atas, tidak mempengaruhi hitungan Kalori/Protein/Lemak.</div>
                </div>

                <div class="form-group">
                    <label>Catatan</label>
                    <textarea class="form-control" name="catatan" id="p_catatan" rows="2"></textarea>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closePasienModal()">Batal</button>
                    <button type="submit" class="btn">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const PASIEN_STORE_URL = @json(route('pasien.store'));
        const PASIEN_UPDATE_URL_BASE = @json(route('pasien.index'));
        const BMI_KATEGORIS = @json($bmiKategoris->map(fn ($k) => ['batas_atas' => $k->batas_atas, 'label' => $k->label]));

        function hitungBbIdeal(tb, jk) {
            if (!tb) return null;
            const batas = jk === 'P' ? 150 : 160;
            let dasar = tb - 100;
            if (tb >= batas) dasar -= 0.1 * dasar;
            return dasar;
        }

        function hitungBmiLive() {
            const bb = parseFloat(document.getElementById('p_bb').value);
            const tb = parseFloat(document.getElementById('p_tb').value);
            const jk = document.getElementById('p_jk').value;
            const box = document.getElementById('bmiPreview');

            if (!bb || !tb) {
                box.style.display = 'none';
                return;
            }

            const tbM = tb / 100;
            const bmi = bb / (tbM * tbM);
            let kategori = '-';
            for (const k of BMI_KATEGORIS) {
                if (k.batas_atas === null || bmi < k.batas_atas) {
                    kategori = k.label;
                    break;
                }
            }

            const bbi = hitungBbIdeal(tb, jk);
            const bba = bbi + 0.25 * (bb - bbi);

            document.getElementById('bmi_val').textContent = bmi.toFixed(1);
            document.getElementById('bmi_kat').textContent = kategori;
            document.getElementById('bbi_val').textContent = bbi.toFixed(1);
            document.getElementById('bba_val').textContent = bba.toFixed(1);
            box.style.display = 'block';
        }

        document.getElementById('p_jk').addEventListener('change', hitungBmiLive);

        function openPasienModal(item) {
            const form = document.getElementById('pasienForm');
            form.reset();
            document.getElementById('bmiPreview').style.display = 'none';

            if (item && item.id) {
                document.getElementById('pasienModalTitle').textContent = 'Ubah Pasien';
                form.action = PASIEN_UPDATE_URL_BASE + '/' + item.id;
                document.getElementById('pasienMethod').value = 'PATCH';

                document.getElementById('p_nama').value = item.nama ?? '';
                document.getElementById('p_usia').value = item.usia ?? '';
                document.getElementById('p_jk').value = item.jenis_kelamin ?? 'P';
                document.getElementById('p_bb').value = item.bb ?? '';
                document.getElementById('p_tb').value = item.tb ?? '';
                document.getElementById('p_diagnosis').value = item.diagnosis ?? '';
                document.getElementById('p_catatan').value = item.catatan ?? '';

                const kategoriIds = (item.kategori_diagnosis_gizis || []).map(k => String(k.id));
                document.querySelectorAll('#p_kategori_diagnosis input[type=checkbox]').forEach(cb => {
                    cb.checked = kategoriIds.includes(cb.value);
                });

                const modifikasiIds = (item.modifikasi_diets || []).map(m => String(m.id));
                document.querySelectorAll('#p_modifikasi_diet input[type=checkbox]').forEach(cb => {
                    cb.checked = modifikasiIds.includes(cb.value);
                });

                hitungBmiLive();
            } else {
                document.getElementById('pasienModalTitle').textContent = 'Tambah Pasien';
                form.action = PASIEN_STORE_URL;
                document.getElementById('pasienMethod').value = 'POST';
            }

            document.getElementById('pasienModal').classList.add('show');
        }

        function closePasienModal() {
            document.getElementById('pasienModal').classList.remove('show');
        }

        document.getElementById('pasienModal').addEventListener('click', function (e) {
            if (e.target === this) closePasienModal();
        });

        @if ($errors->any())
            openPasienModal(@json(old()));
        @endif
    </script>
@endsection
