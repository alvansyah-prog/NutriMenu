@extends('layouts.app')

@section('title', 'Food Recall 24 Jam')

@section('content')
    <div class="card">
        <div class="card-title">Food Recall 24 Jam</div>

        <div class="form-group">
            <label>Pasien</label>
            <select class="form-control" id="f_pasien"></select>
        </div>

        <div id="pasienInfo"></div>

        <div class="form-row">
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" class="form-control" id="f_tanggal">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Target Kalori (kkal)</label>
                <input type="number" step="1" class="form-control" id="f_kalori_target">
            </div>
            <div class="form-group">
                <label>Target Protein (g)</label>
                <input type="number" step="0.1" class="form-control" id="f_protein_target">
            </div>
            <div class="form-group">
                <label>Target Lemak (g)</label>
                <input type="number" step="0.1" class="form-control" id="f_lemak_target">
            </div>
            <div class="form-group">
                <label>Target Karbohidrat (g)</label>
                <input type="number" step="0.1" class="form-control" id="f_karbo_target">
            </div>
        </div>
        <div class="form-hint" style="margin-top:-8px;margin-bottom:14px;">Isi manual sesuai kebutuhan gizi pasien — Food Recall mencatat asupan nyata pasien dan tidak diambil otomatis dari Perencanaan Menu manapun.</div>

        <div class="form-group">
            <label>Catatan</label>
            <textarea class="form-control" id="f_catatan" rows="2"></textarea>
        </div>
    </div>

    <div class="card">
        <div class="toolbar">
            <div class="card-title" style="margin:0;">Makanan &amp; Minuman yang Dikonsumsi</div>
            <button type="button" class="btn btn-outline" onclick="addItem()">+ Tambah Baris</button>
        </div>
        <div id="itemsContainer"></div>
    </div>

    <div class="wizard-actions" style="margin-bottom:24px;">
        <a href="{{ route('food-recall.index') }}" class="btn btn-secondary">&larr; Kembali</a>
        <button type="button" class="btn" onclick="submitFoodRecall()">Simpan Food Recall</button>
    </div>
@endsection

@push('styles')
<style>
    .txt-green { color: var(--hijau-dark); font-weight: 600; }
    .txt-red { color: var(--merah); font-weight: 600; }
    .wizard-actions { display: flex; justify-content: space-between; }
    table.item-tbl { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    table.item-tbl th, table.item-tbl td { border: 1px solid var(--border); padding: 7px 9px; }
    table.item-tbl th { background: var(--hijau-light); color: var(--hijau-dark); font-size: 12px; text-align: left; }
    table.item-tbl select, table.item-tbl input { width: 100%; padding: 5px; border: 1px solid var(--border); border-radius: 5px; }
    table.item-tbl tfoot td { font-weight: 700; background: #fafcfb; }
    .urt-hint { font-size: 10.5px; color: #8a9a92; margin-top: 3px; line-height: 1.3; }
</style>
@endpush

@push('scripts')
<script>
    const NM = @json($bootstrap);

    const state = {
        pasien_id: null,
        tanggal: NM.today,
        kalori_target: '',
        protein_target: '',
        lemak_target: '',
        karbo_target: '',
        catatan: '',
        items: [{ sumber: 'bahan', bahan_id: null, tkpi_makanan_id: null, waktu_makan_id: null, gram_dimakan: '', urt_dimakan: '', terakhir: null, nama_manual: '', energi_manual: '', protein_manual: '', lemak_manual: '', karbo_manual: '' }],
    };

    function num(n) { n = parseFloat(n); return isFinite(n) ? n : 0; }
    function fmt1(n) { n = parseFloat(n); return isFinite(n) ? n.toFixed(1) : '0.0'; }
    // Buat isi ulang input URT/Gram yang lagi TIDAK diketik pengguna, tanpa
    // menambah angka nol yang aneh (mis. "2" bukan "2.000").
    function trimNum(n) { n = parseFloat(n); return isFinite(n) ? parseFloat(n.toFixed(3)).toString() : ''; }
    // Buat teks keterangan "1 g = ... satuan" — rasionya sering < 1, jadi
    // butuh lebih banyak desimal supaya tidak tampil "0".
    function fmtKecil(n) { n = parseFloat(n); return (isFinite(n) && n > 0) ? parseFloat(n.toFixed(4)).toString() : '0'; }

    function bahanOptionsHtml(selectedId) {
        const groups = {};
        NM.bahans.forEach(b => {
            if (!groups[b.golongan_label]) groups[b.golongan_label] = [];
            groups[b.golongan_label].push(b);
        });
        let html = '<option value="">-- pilih bahan --</option>';
        Object.keys(groups).forEach(label => {
            html += `<optgroup label="${label}">`;
            groups[label].forEach(b => {
                html += `<option value="${b.id}" ${b.id === selectedId ? 'selected' : ''}>${b.nama}</option>`;
            });
            html += '</optgroup>';
        });
        return html;
    }

    // TKPI dipakai KHUSUS di Food Recall (bukan Perencanaan Makan) — mencatat
    // asupan nyata pasien, jadi tidak dibatasi kurasi selingan seperti daftar
    // bahan DKBM. Akan kosong sampai data TKPI diimpor (lihat php artisan tkpi:import).
    function tkpiOptionsHtml(selectedId) {
        const groups = {};
        (NM.tkpiMakanans || []).forEach(t => {
            const label = t.kategori || 'Lainnya';
            if (!groups[label]) groups[label] = [];
            groups[label].push(t);
        });
        let html = '<option value="">-- cari bahan TKPI --</option>';
        Object.keys(groups).forEach(label => {
            html += `<optgroup label="${label}">`;
            groups[label].forEach(t => {
                html += `<option value="${t.id}" ${t.id === selectedId ? 'selected' : ''}>${t.nama}</option>`;
            });
            html += '</optgroup>';
        });
        return html;
    }

    function waktuOptionsHtml(selectedId) {
        let html = '<option value="">-- semua / tidak spesifik --</option>';
        NM.waktuMakans.forEach(w => {
            html += `<option value="${w.id}" ${w.id === selectedId ? 'selected' : ''}>${w.nama}</option>`;
        });
        return html;
    }

    // Untuk bahan/TKPI yang datanya punya URT (Ukuran Rumah Tangga): pengguna
    // boleh ketik salah satu — JUMLAH URT atau GRAM — field yang satunya lagi
    // dihitung otomatis dari situ. item.terakhir menandai field mana yang
    // TERAKHIR diketik pengguna, itu jadi "sumber kebenaran"-nya (lihat
    // hitungGramUrt()). Kalau bahan/TKPI tidak punya data URT sama sekali,
    // otomatis balik ke input Gram langsung seperti sebelumnya.
    function hitungGramUrt(item, punyaUrt, satuanGram) {
        if (!punyaUrt) {
            return { gram: num(item.gram_dimakan), urt: null };
        }
        if (item.terakhir === 'gram') {
            const gram = num(item.gram_dimakan);
            return { gram, urt: (satuanGram > 0 && gram > 0) ? gram / satuanGram : 0 };
        }
        const urt = num(item.urt_dimakan);
        return { gram: urt > 0 ? urt * satuanGram : 0, urt };
    }

    function hitungItem(item) {
        if (item.sumber === 'manual') {
            return {
                gram: num(item.gram_dimakan) || null,
                urt: null, punyaUrt: false, satuanGram: 0, urtSatuanLabel: '',
                energi: num(item.energi_manual),
                protein: num(item.protein_manual),
                lemak: num(item.lemak_manual),
                karbo: num(item.karbo_manual),
            };
        }

        if (item.sumber === 'tkpi') {
            const t = (NM.tkpiMakanans || []).find(x => x.id === item.tkpi_makanan_id);
            if (!t) {
                return { gram: null, urt: null, punyaUrt: false, satuanGram: 0, urtSatuanLabel: '', energi: 0, protein: 0, lemak: 0, karbo: 0 };
            }

            // TKPI tidak punya konsep "porsi" seperti Bahan DKBM — urt_gram
            // adalah gram utk 1 satuan URT-nya langsung (mis. "1 centong = 100g").
            const punyaUrt = !!(t.urt_gram && t.urt_satuan);
            const satuanGram = punyaUrt ? num(t.urt_gram) : 0;
            const { gram, urt } = hitungGramUrt(item, punyaUrt, satuanGram);

            if (!gram) {
                return { gram: gram || null, urt: urt || null, punyaUrt, satuanGram, urtSatuanLabel: t.urt_satuan || '', energi: 0, protein: 0, lemak: 0, karbo: 0 };
            }

            const faktor = gram / 100;
            return {
                gram, urt, punyaUrt, satuanGram, urtSatuanLabel: t.urt_satuan || '',
                energi: faktor * num(t.energi_kkal),
                protein: faktor * num(t.protein_g),
                lemak: faktor * num(t.lemak_g),
                karbo: faktor * num(t.karbohidrat_g),
            };
        }

        const bahan = NM.bahans.find(b => b.id === item.bahan_id);
        if (!bahan) {
            return { gram: null, urt: null, punyaUrt: false, satuanGram: 0, urtSatuanLabel: '', energi: 0, protein: 0, lemak: 0, karbo: 0 };
        }

        const punyaUrt = !!(bahan.urt_jumlah && bahan.gram);
        const satuanGram = punyaUrt ? bahan.gram / bahan.urt_jumlah : 0;
        const { gram, urt } = hitungGramUrt(item, punyaUrt, satuanGram);

        if (!bahan.gram || !gram) {
            return { gram: gram || null, urt: urt || null, punyaUrt, satuanGram, urtSatuanLabel: bahan.urt_satuan || '', energi: 0, protein: 0, lemak: 0, karbo: 0 };
        }

        const porsi = gram / bahan.gram;
        return {
            gram, urt, punyaUrt, satuanGram, urtSatuanLabel: bahan.urt_satuan || '',
            energi: porsi * num(bahan.energi),
            protein: porsi * num(bahan.protein),
            lemak: porsi * num(bahan.lemak),
            karbo: porsi * num(bahan.karbo),
        };
    }

    function addItem() {
        state.items.push({ sumber: 'bahan', bahan_id: null, tkpi_makanan_id: null, waktu_makan_id: null, gram_dimakan: '', urt_dimakan: '', terakhir: null, nama_manual: '', energi_manual: '', protein_manual: '', lemak_manual: '', karbo_manual: '' });
        renderItems();
    }

    function removeItem(index) {
        if (state.items.length <= 1) return;
        state.items.splice(index, 1);
        renderItems();
    }

    function onItemChange(index, field, value) {
        state.items[index][field] = (field === 'bahan_id' || field === 'waktu_makan_id' || field === 'tkpi_makanan_id')
            ? (value ? parseInt(value, 10) : null)
            : value;

        // Ganti bahan/TKPI/sumber = URT & Gram yang sudah diisi jadi tidak
        // relevan lagi (rasio konversinya beda) — reset supaya tidak salah tampil.
        if (field === 'bahan_id' || field === 'tkpi_makanan_id' || field === 'sumber') {
            state.items[index].urt_dimakan = '';
            state.items[index].gram_dimakan = '';
            state.items[index].terakhir = null;
        }

        renderItems();
    }

    function cls(diffBase, target) {
        if (!target) return '';
        return Math.abs(diffBase - target) / target * 100 <= 5 ? 'txt-green' : 'txt-red';
    }

    // Field yang diketik langsung (URT, Gram, input manual) TIDAK boleh lewat
    // renderItems() penuh: renderItems mengganti innerHTML seluruh tabel,
    // menghancurkan-lalu-membuat-ulang elemen <input> yang sedang difokus di
    // tengah pengetikan. Memindah fokus balik ke input yang baru saja tidak
    // cukup — <input type="number"> tidak mendukung setSelectionRange(), jadi
    // browser (Chrome) meletakkan kursor di AWAL field, bukan di akhir, sehingga
    // digit berikutnya (mis. "0" dari "10") disisipkan sebelum digit pertama
    // ("10" jadi "01"). Solusinya: field-field ini cukup memperbarui sel-sel
    // turunannya (E/P/L/KH per baris + footer) lewat DOM secara langsung,
    // tanpa pernah menyentuh elemen <input>-nya sendiri.
    function onItemInput(index, field, value) {
        state.items[index][field] = value;
        if (field === 'urt_dimakan' || field === 'gram_dimakan') {
            state.items[index].terakhir = field === 'urt_dimakan' ? 'urt' : 'gram';
        }
        recalcRow(index);
        recalcFooter();
    }

    function recalcRow(index) {
        const row = document.querySelector(`#itemsContainer tr[data-row="${index}"]`);
        if (!row) return;
        const item = state.items[index];
        const hasil = hitungItem(item);

        // Isi ulang field URT/Gram yang SATUNYA LAGI (bukan yang sedang diketik)
        // dengan hasil konversi otomatis.
        if (hasil.punyaUrt) {
            const targetField = item.terakhir === 'gram' ? 'urt_dimakan' : 'gram_dimakan';
            const targetVal = item.terakhir === 'gram' ? hasil.urt : hasil.gram;
            item[targetField] = targetVal || '';
            const el = row.querySelector(`[data-field="${targetField}"]`);
            if (el) el.value = targetVal ? trimNum(targetVal) : '';
        }

        ['energi', 'protein', 'lemak', 'karbo'].forEach(key => {
            const el = row.querySelector(`[data-cell="${key}"]`);
            if (el) el.textContent = hasil[key] ? fmt1(hasil[key]) : '-';
        });
    }

    function recalcFooter() {
        let totalE = 0, totalP = 0, totalL = 0, totalK = 0;
        state.items.forEach(item => {
            const hasil = hitungItem(item);
            totalE += hasil.energi; totalP += hasil.protein; totalL += hasil.lemak; totalK += hasil.karbo;
        });

        const targetE = num(document.getElementById('f_kalori_target')?.value ?? state.kalori_target);
        const targetP = num(document.getElementById('f_protein_target')?.value ?? state.protein_target);
        const targetL = num(document.getElementById('f_lemak_target')?.value ?? state.lemak_target);
        const targetK = num(document.getElementById('f_karbo_target')?.value ?? state.karbo_target);

        let persenP = 0, persenL = 0, persenK = 0;
        if (totalE > 0) {
            persenP = Math.round(totalP * 4 / totalE * 100);
            persenL = Math.round(totalL * 9 / totalE * 100);
            persenK = 100 - persenP - persenL;
        }

        const totals = { energi: [totalE, targetE, null], protein: [totalP, targetP, persenP], lemak: [totalL, targetL, persenL], karbo: [totalK, targetK, persenK] };
        Object.keys(totals).forEach(key => {
            const [val, target, persen] = totals[key];
            const el = document.querySelector(`#itemsContainer [data-total="${key}"]`);
            if (!el) return;
            el.className = cls(val, target);
            el.innerHTML = persen !== null ? `${fmt1(val)} <small>(${persen}%)</small>` : fmt1(val);
        });

        ['energi', 'protein', 'lemak', 'karbo'].forEach(key => {
            const el = document.querySelector(`#itemsContainer [data-target="${key}"]`);
            if (el) el.textContent = fmt1(totals[key][1]);
        });
    }

    function renderItems() {
        let totalE = 0, totalP = 0, totalL = 0, totalK = 0;

        const rows = state.items.map((item, i) => {
            const hasil = hitungItem(item);
            totalE += hasil.energi; totalP += hasil.protein; totalL += hasil.lemak; totalK += hasil.karbo;

            let bahanCell;
            const punyaUrt = hasil.punyaUrt;
            const satuanGram = hasil.satuanGram;
            const urtSatuanLabel = hasil.urtSatuanLabel || 'URT';

            if (item.sumber === 'manual') {
                bahanCell = `
                <div style="display:flex;flex-direction:column;gap:4px;">
                    <input type="text" placeholder="Nama makanan (mis. Onde-onde)" value="${item.nama_manual ?? ''}" oninput="onItemInput(${i}, 'nama_manual', this.value)">
                    <div style="display:flex;gap:4px;">
                        <input type="number" step="0.1" min="0" placeholder="Energi kkal" value="${item.energi_manual ?? ''}" oninput="onItemInput(${i}, 'energi_manual', this.value)">
                        <input type="number" step="0.1" min="0" placeholder="Protein g" value="${item.protein_manual ?? ''}" oninput="onItemInput(${i}, 'protein_manual', this.value)">
                        <input type="number" step="0.1" min="0" placeholder="Lemak g" value="${item.lemak_manual ?? ''}" oninput="onItemInput(${i}, 'lemak_manual', this.value)">
                        <input type="number" step="0.1" min="0" placeholder="KH g" value="${item.karbo_manual ?? ''}" oninput="onItemInput(${i}, 'karbo_manual', this.value)">
                    </div>
                    <button type="button" class="btn btn-outline btn-sm" style="align-self:flex-start;" onclick="onItemChange(${i}, 'sumber', 'bahan')">&larr; Pilih dari daftar</button>
                </div>`;
            } else if (item.sumber === 'tkpi') {
                bahanCell = `
                <select onchange="onItemChange(${i}, 'tkpi_makanan_id', this.value)">${tkpiOptionsHtml(item.tkpi_makanan_id)}</select>
                <div style="display:flex;gap:4px;margin-top:4px;">
                    <button type="button" class="btn btn-outline btn-sm" onclick="onItemChange(${i}, 'sumber', 'bahan')">&larr; Daftar Bahan (DKBM)</button>
                    <button type="button" class="btn btn-outline btn-sm" onclick="onItemChange(${i}, 'sumber', 'manual')">+ Input manual</button>
                </div>`;
            } else {
                bahanCell = `
                <select onchange="onItemChange(${i}, 'bahan_id', this.value)">${bahanOptionsHtml(item.bahan_id)}</select>
                <div style="display:flex;gap:4px;margin-top:4px;">
                    <button type="button" class="btn btn-outline btn-sm" onclick="onItemChange(${i}, 'sumber', 'tkpi')">🔎 Cari di TKPI</button>
                    <button type="button" class="btn btn-outline btn-sm" onclick="onItemChange(${i}, 'sumber', 'manual')">+ Input manual</button>
                </div>`;
            }

            const urtCell = punyaUrt
                ? `<input type="number" step="0.01" min="0" data-field="urt_dimakan" value="${item.urt_dimakan ?? ''}" oninput="onItemInput(${i}, 'urt_dimakan', this.value)" placeholder="${urtSatuanLabel}">
                   <div class="urt-hint">1 ${urtSatuanLabel} = ${fmt1(satuanGram)} g</div>`
                : `<span style="opacity:.5;display:block;text-align:center;">&mdash;</span>`;

            const gramCell = `<input type="number" step="0.1" min="0" data-field="gram_dimakan" value="${item.gram_dimakan ?? ''}" oninput="onItemInput(${i}, 'gram_dimakan', this.value)" placeholder="gram">`
                + (punyaUrt ? `<div class="urt-hint">1 g = ${fmtKecil(satuanGram > 0 ? 1 / satuanGram : 0)} ${urtSatuanLabel}</div>` : '');

            return `<tr data-row="${i}">
                <td><select onchange="onItemChange(${i}, 'waktu_makan_id', this.value)">${waktuOptionsHtml(item.waktu_makan_id)}</select></td>
                <td>${bahanCell}</td>
                <td>${urtCell}</td>
                <td>${gramCell}</td>
                <td style="text-align:center;" data-cell="energi">${hasil.energi ? fmt1(hasil.energi) : '-'}</td>
                <td style="text-align:center;" data-cell="protein">${hasil.protein ? fmt1(hasil.protein) : '-'}</td>
                <td style="text-align:center;" data-cell="lemak">${hasil.lemak ? fmt1(hasil.lemak) : '-'}</td>
                <td style="text-align:center;" data-cell="karbo">${hasil.karbo ? fmt1(hasil.karbo) : '-'}</td>
                <td><button type="button" class="btn btn-danger btn-sm" onclick="removeItem(${i})" ${state.items.length <= 1 ? 'disabled' : ''}>Hapus</button></td>
            </tr>`;
        }).join('');

        const targetE = num(document.getElementById('f_kalori_target')?.value ?? state.kalori_target);
        const targetP = num(document.getElementById('f_protein_target')?.value ?? state.protein_target);
        const targetL = num(document.getElementById('f_lemak_target')?.value ?? state.lemak_target);
        const targetK = num(document.getElementById('f_karbo_target')?.value ?? state.karbo_target);

        const energiFromMakro = totalE;
        let persenP = 0, persenL = 0, persenK = 0;
        if (energiFromMakro > 0) {
            persenP = Math.round(totalP * 4 / energiFromMakro * 100);
            persenL = Math.round(totalL * 9 / energiFromMakro * 100);
            persenK = 100 - persenP - persenL;
        }

        document.getElementById('itemsContainer').innerHTML = `
            <table class="item-tbl">
                <thead>
                    <tr>
                        <th>Waktu Makan</th><th>Bahan</th><th>URT</th><th>Gram</th>
                        <th>E (kkal)</th><th>P (g)</th><th>L (g)</th><th>KH (g)</th><th></th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
                <tfoot>
                    <tr>
                        <td colspan="4">TOTAL ASUPAN</td>
                        <td class="${cls(totalE, targetE)}" data-total="energi">${fmt1(totalE)}</td>
                        <td class="${cls(totalP, targetP)}" data-total="protein">${fmt1(totalP)} <small>(${persenP}%)</small></td>
                        <td class="${cls(totalL, targetL)}" data-total="lemak">${fmt1(totalL)} <small>(${persenL}%)</small></td>
                        <td class="${cls(totalK, targetK)}" data-total="karbo">${fmt1(totalK)} <small>(${persenK}%)</small></td>
                        <td></td>
                    </tr>
                    ${(targetE || targetP || targetL || targetK) ? `<tr>
                        <td colspan="4">TARGET</td>
                        <td data-target="energi">${fmt1(targetE)}</td>
                        <td data-target="protein">${fmt1(targetP)}</td>
                        <td data-target="lemak">${fmt1(targetL)}</td>
                        <td data-target="karbo">${fmt1(targetK)}</td>
                        <td></td>
                    </tr>` : ''}
                </tfoot>
            </table>
        `;
    }

    function renderPasienSelect() {
        const options = `<option value="">-- pilih pasien --</option>` +
            NM.pasiens.map(p => `<option value="${p.id}">${p.nama} (${p.usia} th, ${p.jenis_kelamin})</option>`).join('');
        document.getElementById('f_pasien').innerHTML = options;
    }

    function renderPasienInfo() {
        const box = document.getElementById('pasienInfo');
        const p = NM.pasiens.find(x => x.id === state.pasien_id);
        if (!p || !p.bmi) { box.innerHTML = ''; return; }

        box.innerHTML = `<div class="info-box" style="background:var(--hijau-light);border-radius:8px;padding:10px 14px;font-size:13.5px;margin-bottom:14px;">
            <b>BMI:</b> ${fmt1(p.bmi)} (${p.bmi_kategori}) &nbsp;|&nbsp;
            <b>TB:</b> ${p.tb ? fmt1(p.tb) + ' cm' : '-'} &nbsp;|&nbsp;
            <b>BB:</b> ${p.bb ? fmt1(p.bb) + ' kg' : '-'}
        </div>`;
    }

    document.getElementById('f_pasien').addEventListener('change', function () {
        state.pasien_id = this.value ? parseInt(this.value, 10) : null;
        renderPasienInfo();
    });

    ['f_kalori_target', 'f_protein_target', 'f_lemak_target', 'f_karbo_target'].forEach(id => {
        document.getElementById(id).addEventListener('input', renderItems);
    });

    /* ---------- AUTOSAVE DRAFT (localStorage) ---------- */
    // Supaya kalau sesi ketendang (login dari device lain) di tengah pengisian,
    // isian yang belum sempat disimpan ke server tidak hilang total.
    const DRAFT_KEY = 'nutrimenu_draft_food_recall';

    function syncFormIntoState() {
        state.pasien_id = document.getElementById('f_pasien').value ? parseInt(document.getElementById('f_pasien').value, 10) : null;
        state.tanggal = document.getElementById('f_tanggal').value;
        state.kalori_target = document.getElementById('f_kalori_target').value;
        state.protein_target = document.getElementById('f_protein_target').value;
        state.lemak_target = document.getElementById('f_lemak_target').value;
        state.karbo_target = document.getElementById('f_karbo_target').value;
        state.catatan = document.getElementById('f_catatan').value;
    }

    function saveDraftToStorage() {
        syncFormIntoState();
        try {
            localStorage.setItem(DRAFT_KEY, JSON.stringify({ savedAt: Date.now(), state }));
        } catch (e) {}
    }

    function clearDraft() {
        try { localStorage.removeItem(DRAFT_KEY); } catch (e) {}
    }

    function tryRestoreDraft() {
        let raw;
        try { raw = localStorage.getItem(DRAFT_KEY); } catch (e) { raw = null; }
        if (!raw) return;

        let parsed;
        try { parsed = JSON.parse(raw); } catch (e) { clearDraft(); return; }
        if (!parsed || !parsed.state) { clearDraft(); return; }

        const savedAt = parsed.savedAt ? new Date(parsed.savedAt).toLocaleString('id-ID') : 'sebelumnya';
        if (!confirm(`Ditemukan draft Food Recall yang belum tersimpan (dari ${savedAt}). Lanjutkan draft ini?`)) {
            clearDraft();
            return;
        }

        Object.assign(state, parsed.state);
        document.getElementById('f_pasien').value = state.pasien_id ?? '';
        renderPasienInfo();
        document.getElementById('f_tanggal').value = state.tanggal ?? NM.today;
        document.getElementById('f_kalori_target').value = state.kalori_target ?? '';
        document.getElementById('f_protein_target').value = state.protein_target ?? '';
        document.getElementById('f_lemak_target').value = state.lemak_target ?? '';
        document.getElementById('f_karbo_target').value = state.karbo_target ?? '';
        document.getElementById('f_catatan').value = state.catatan ?? '';
    }

    function submitFoodRecall() {
        const pasienId = document.getElementById('f_pasien').value;
        if (!pasienId) { alert('Pilih pasien terlebih dahulu.'); return; }

        const items = state.items
            .filter(i => {
                const hasil = hitungItem(i);
                if (i.sumber === 'manual') return i.nama_manual && num(i.energi_manual) > 0 && num(hasil.gram) > 0;
                if (i.sumber === 'tkpi') return i.tkpi_makanan_id && num(hasil.gram) > 0;
                return i.bahan_id && num(hasil.gram) > 0;
            })
            .map(i => {
                const hasil = hitungItem(i);
                if (i.sumber === 'manual') {
                    return {
                        waktu_makan_id: i.waktu_makan_id,
                        gram_dimakan: num(hasil.gram),
                        nama_manual: i.nama_manual,
                        energi_manual: num(i.energi_manual),
                        protein_manual: num(i.protein_manual),
                        lemak_manual: num(i.lemak_manual),
                        karbo_manual: num(i.karbo_manual),
                    };
                }
                if (i.sumber === 'tkpi') {
                    return {
                        tkpi_makanan_id: i.tkpi_makanan_id,
                        waktu_makan_id: i.waktu_makan_id,
                        gram_dimakan: num(hasil.gram),
                        urt_dimakan: i.urt_dimakan ? num(i.urt_dimakan) : null,
                    };
                }
                return {
                    bahan_id: i.bahan_id,
                    waktu_makan_id: i.waktu_makan_id,
                    gram_dimakan: num(hasil.gram),
                    urt_dimakan: i.urt_dimakan ? num(i.urt_dimakan) : null,
                };
            });

        if (items.length === 0) { alert('Tambahkan minimal 1 bahan/makanan yang dimakan.'); return; }

        const payload = {
            pasien_id: parseInt(pasienId, 10),
            tanggal: document.getElementById('f_tanggal').value,
            kalori_target: document.getElementById('f_kalori_target').value || null,
            protein_target: document.getElementById('f_protein_target').value || null,
            lemak_target: document.getElementById('f_lemak_target').value || null,
            karbo_target: document.getElementById('f_karbo_target').value || null,
            catatan: document.getElementById('f_catatan').value || null,
            items,
        };

        fetch(NM.storeUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': window.CSRF_TOKEN,
            },
            body: JSON.stringify(payload),
        })
        .then(async res => {
            let data = null;
            try { data = await res.json(); } catch (e) { data = null; }

            if (!res.ok) {
                if (res.status === 401 || res.status === 419) {
                    alert('Sesi login sudah habis. Anda akan diarahkan ke halaman login — catat dulu data di form ini kalau perlu, karena akan hilang.');
                    window.location = @json(route('login'));
                    return;
                }
                if (res.status === 403) {
                    alert('Akun Anda tidak punya akses untuk menyimpan Food Recall. Hubungi admin.');
                    return;
                }
                const msg = data?.errors
                    ? Object.values(data.errors).flat().join('\n')
                    : (data?.message || `Gagal menyimpan food recall (kode ${res.status}).`);
                alert(msg);
                return;
            }
            clearDraft();
            window.location = data.redirect;
        })
        .catch(() => alert('Terjadi kesalahan jaringan. Coba lagi.'));
    }

    document.getElementById('f_tanggal').value = NM.today;
    renderPasienSelect();
    tryRestoreDraft();
    renderItems();
    setInterval(saveDraftToStorage, 5000);
</script>
@endpush
