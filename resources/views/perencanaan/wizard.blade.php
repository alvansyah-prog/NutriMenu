@extends('layouts.app')

@section('title', 'Perencanaan Menu')

@section('content')
    <div class="card">
        <div style="display:flex;gap:0;margin-bottom:22px;border-bottom:1px solid var(--border);" id="stepTabs">
            <div class="step-tab" data-step="1">1. Kebutuhan Gizi</div>
            <div class="step-tab" data-step="2">2. Pembagian Kalori</div>
            <div class="step-tab" data-step="3">3. Distribusi Porsi</div>
        </div>

        <div id="step1"></div>
        <div id="step2" style="display:none;"></div>
        <div id="step3" style="display:none;"></div>
    </div>
@endsection

@push('styles')
<style>
    .step-tab {
        padding: 10px 18px;
        font-size: 14px;
        font-weight: 600;
        color: var(--abu);
        border-bottom: 3px solid transparent;
        cursor: pointer;
    }
    .step-tab.active { color: var(--hijau-dark); border-bottom-color: var(--hijau); }
    .step-tab.done { color: var(--hijau); }
    .info-box { background: var(--hijau-light); border-radius: 8px; padding: 12px 16px; font-size: 13.5px; margin-bottom: 16px; }
    .info-box b { color: var(--hijau-dark); }
    .wizard-actions { display: flex; justify-content: space-between; margin-top: 20px; }
    .matrix-wrap { overflow-x: auto; }
    table.matrix { width: 100%; border-collapse: collapse; font-size: 13px; white-space: nowrap; }
    table.matrix th, table.matrix td { border: 1px solid var(--border); padding: 7px 9px; text-align: center; }
    table.matrix th { background: var(--hijau-light); color: var(--hijau-dark); font-size: 12px; }
    table.matrix td.row-label { text-align: left; font-weight: 600; white-space: normal; min-width: 160px; }
    table.matrix td.row-label small { display: block; font-weight: 400; color: var(--abu); }
    table.matrix input.porsi-input { width: 60px; padding: 5px; text-align: center; border: 1px solid var(--border); border-radius: 5px; }
    table.matrix tfoot td { font-weight: 700; background: #fafcfb; }
    .txt-green { color: var(--hijau-dark); }
    .txt-red { color: var(--merah); }
    .persen-input { width: 80px; padding: 6px 8px; border: 1px solid var(--border); border-radius: 5px; text-align: center; }
    .macro-gram-hint { font-size: 15px; font-weight: 700; color: #000; }
</style>
@endpush

@push('scripts')
<script>
    const NM = @json($bootstrap);

    const state = {
        step: 1,
        pasien_id: NM.preselectPasienId ?? (NM.prefill ? NM.prefill.pasien_id : null),
        kalori: NM.prefill?.kalori ?? '',
        protein: NM.prefill?.protein ?? '',
        lemak: NM.prefill?.lemak ?? '',
        karbo: NM.prefill?.karbo ?? '',
        cairan: NM.prefill?.cairan ?? NM.cairanDefault,
        tanggal: NM.today,
        slots: NM.prefill?.slots ? JSON.parse(JSON.stringify(NM.prefill.slots)) : NM.waktuMakans.map(w => ({
            waktu_makan_id: w.id, nama: w.nama, jam: w.jam, persen: parseFloat(w.persen_default),
        })),
        porsi: NM.prefill?.porsi ? JSON.parse(JSON.stringify(NM.prefill.porsi)) : {},
        totalPorsi: {},
        templateSelectedId: null,
        templateSource: null, // 'auto' | 'manual'
        templateAppliedForKalori: null,
        bbBasis: NM.prefill?.bb_acuan_sumber === 'manual' ? 'manual' : null, // 'aktual'|'ideal'|'adjusted'|'manual'
        bbAcuanManual: NM.prefill?.bb_acuan_manual ?? '',
        energiSumber: NM.prefill?.energi_sumber ?? 'otomatis', // 'otomatis' | 'manual'
        energiManualKkalPerKgbb: NM.prefill?.energi_manual_kkal_per_kgbb ?? '',
        energiMetode: NM.prefill?.energi_metode ?? null, // 'standar'|'manual_kkal_kgbb'|'basal_stres'|'diagnosis'
        faktorStresId: null,
        proteinSumber: NM.prefill?.protein_sumber ?? 'otomatis', // 'otomatis' | 'manual' | 'manual_gkgbb'
        proteinManualGPerKgbb: NM.prefill?.protein_manual_g_per_kgbb ?? '',
        proteinBbBasis: NM.prefill?.protein_manual_bb_basis ?? null, // 'aktual'|'ideal'|'adjusted' — independen dari bbBasis energi
        macroPriority: NM.prefill?.macro_priority ?? 'lemak', // 'lemak' | 'karbo'
    };

    // Slot dengan persen 0% tidak boleh punya porsi tersisa (mis. dari rencana lama
    // sebelum persennya diturunkan ke 0, atau sisa distribusi otomatis "Total Porsi").
    function bersihkanPorsiSlotNolPersen() {
        state.slots.forEach((s, i) => {
            if (num(s.persen) === 0) {
                Object.keys(state.porsi).forEach(golonganId => {
                    delete state.porsi[golonganId][i];
                });
            }
        });
    }
    bersihkanPorsiSlotNolPersen();

    // Turunkan Total Porsi awal per golongan dari porsi yang sudah ada (alur duplikat)
    Object.keys(state.porsi).forEach(golonganId => {
        const jumlah = Object.values(state.porsi[golonganId]).reduce((a, v) => a + (parseFloat(v) || 0), 0);
        if (jumlah > 0) state.totalPorsi[golonganId] = jumlah;
    });

    function fmt1(n) { n = parseFloat(n); return isFinite(n) ? n.toFixed(1) : '0.0'; }
    function num(n) { n = parseFloat(n); return isFinite(n) ? n : 0; }

    function goStep(step) {
        if (state.step === 1 && document.getElementById('f_kalori')) {
            saveStep1();
        }

        if (step === 2 || step === 3) {
            if (!state.pasien_id) { alert('Pilih pasien terlebih dahulu.'); return; }
            if (!num(state.kalori)) { alert('Isi target kalori terlebih dahulu.'); return; }
        }
        state.step = step;
        document.getElementById('step1').style.display = step === 1 ? 'block' : 'none';
        document.getElementById('step2').style.display = step === 2 ? 'block' : 'none';
        document.getElementById('step3').style.display = step === 3 ? 'block' : 'none';

        document.querySelectorAll('.step-tab').forEach(el => {
            const s = parseInt(el.dataset.step, 10);
            el.classList.toggle('active', s === step);
            el.classList.toggle('done', s < step);
        });

        if (step === 1) renderStep1();
        if (step === 2) renderStep2();
        if (step === 3) renderStep3();
    }

    document.querySelectorAll('.step-tab').forEach(el => {
        el.addEventListener('click', () => goStep(parseInt(el.dataset.step, 10)));
    });

    /* ---------- STEP 1 ---------- */
    function lemakGramKePersen(lemakGram, kalori) {
        kalori = num(kalori);
        return kalori ? (num(lemakGram) * 9 / kalori * 100) : 0;
    }

    function updateLemakKarboPreview() {
        const kalori = num(document.getElementById('f_kalori').value);
        const protein = num(document.getElementById('f_protein').value);

        if (state.macroPriority === 'karbo') {
            const karboPersenEl = document.getElementById('f_karbo_persen');
            if (!karboPersenEl) return;
            const persen = num(karboPersenEl.value);
            const karboGram = kalori * persen / 100 / 4;
            const lemakGram = (kalori - protein * 4 - karboGram * 4) / 9;
            const lemakPersen = kalori ? lemakGram * 9 / kalori * 100 : 0;
            const hint = document.getElementById('f_karbo_gram_hint');
            if (hint) {
                hint.textContent = kalori ? `≈ ${fmt1(karboGram)} g karbohidrat` : '';
                hint.classList.toggle('macro-gram-hint', !!kalori);
            }
            const display = document.getElementById('f_lemak_display');
            if (display) display.value = kalori ? `${fmt1(lemakPersen)}` : '';
            const displayHint = document.getElementById('f_lemak_display_hint');
            if (displayHint) displayHint.textContent = kalori ? `≈ ${fmt1(lemakGram)} g lemak` : '';
        } else {
            const persenEl = document.getElementById('f_lemak_persen');
            if (!persenEl) return;
            const persen = num(persenEl.value);
            const lemakGram = kalori * persen / 100 / 9;
            const karboGram = (kalori - protein * 4 - lemakGram * 9) / 4;
            const karboPersen = kalori ? karboGram * 4 / kalori * 100 : 0;
            const hint = document.getElementById('f_lemak_gram_hint');
            if (hint) {
                hint.textContent = kalori ? `≈ ${fmt1(lemakGram)} g lemak` : '';
                hint.classList.toggle('macro-gram-hint', !!kalori);
            }
            const display = document.getElementById('f_karbo_display');
            if (display) display.value = kalori ? `${fmt1(karboPersen)}` : '';
            const displayHint = document.getElementById('f_karbo_display_hint');
            if (displayHint) displayHint.textContent = kalori ? `≈ ${fmt1(karboGram)} g karbohidrat` : '';
        }
    }

    function onMacroPriorityChange(value) {
        saveStep1();
        state.macroPriority = value;
        renderStep1();
    }

    function renderStep1() {
        const pasienOptions = NM.pasiens.map(p => `<option value="${p.id}" ${p.id === state.pasien_id ? 'selected' : ''}>${p.nama} (${p.usia} th, ${p.jenis_kelamin})</option>`).join('');
        const standarOptions = `<option value="">-- pilih standar (opsional) --</option>` + NM.standarKaloris.map(s => `<option value="${s.id}">${s.nama} — ${s.kalori} kkal</option>`).join('');
        const lemakPersenAwal = state.lemak ? fmt1(lemakGramKePersen(state.lemak, state.kalori)) : '';
        const karboPersenAwal = (state.macroPriority === 'karbo' && state.karbo && num(state.kalori)) ? fmt1(num(state.karbo) * 4 / num(state.kalori) * 100) : '';

        const macroToggle = `
            <div class="form-group" style="max-width:380px;">
                <label style="font-size:12.5px;">Acuan Lemak / Karbohidrat</label>
                <select class="form-control" id="f_macro_priority" onchange="onMacroPriorityChange(this.value)">
                    <option value="lemak" ${state.macroPriority !== 'karbo' ? 'selected' : ''}>Lemak (%) langsung — Karbohidrat = sisa energi</option>
                    <option value="karbo" ${state.macroPriority === 'karbo' ? 'selected' : ''}>Karbohidrat (%) langsung — Lemak = sisa energi (mis. diet rendah karbo)</option>
                </select>
            </div>`;

        const macroFieldsRow = state.macroPriority === 'karbo' ? `
                <div class="form-group">
                    <label>Karbohidrat (% energi)</label>
                    <input type="number" step="0.1" class="form-control" id="f_karbo_persen" value="${karboPersenAwal}" oninput="updateLemakKarboPreview()">
                    <div class="form-hint" id="f_karbo_gram_hint"></div>
                </div>
                <div class="form-group">
                    <label>Lemak (otomatis, % energi)</label>
                    <input type="text" class="form-control" id="f_lemak_display" readonly>
                    <div class="form-hint macro-gram-hint" id="f_lemak_display_hint"></div>
                </div>` : `
                <div class="form-group">
                    <label>Lemak (% energi)</label>
                    <input type="number" step="0.1" class="form-control" id="f_lemak_persen" value="${lemakPersenAwal}" oninput="updateLemakKarboPreview()">
                    <div class="form-hint" id="f_lemak_gram_hint">Umumnya 20-30% energi — bisa lebih rendah (&lt;20%) untuk kondisi yang perlu rendah lemak.</div>
                </div>
                <div class="form-group">
                    <label>Karbohidrat (otomatis, % energi)</label>
                    <input type="text" class="form-control" id="f_karbo_display" readonly>
                    <div class="form-hint macro-gram-hint" id="f_karbo_display_hint"></div>
                </div>`;

        document.getElementById('step1').innerHTML = `
            <div class="form-group">
                <label>Pasien</label>
                <select class="form-control" id="f_pasien">${`<option value="">-- pilih pasien --</option>` + pasienOptions}</select>
            </div>
            <div id="pasienInfo"></div>
            <div id="bbAcuanInfo"></div>
            <div id="diagnosisGiziInfo"></div>
            <div id="modifikasiDietInfo"></div>

            <div class="form-group" style="max-width:340px;">
                <label>Ambil dari Standar Kalori</label>
                <select class="form-control" id="f_standar">${standarOptions}</select>
                <div class="form-hint" id="standarKaloriHint"></div>
            </div>

            <div id="energiMetodeBox"></div>

            ${macroToggle}
            <div class="form-row">
                <div class="form-group">
                    <label>Kalori (kkal)</label>
                    <input type="number" step="1" class="form-control" id="f_kalori" value="${state.kalori}" oninput="state.energiSumber='manual'; updateLemakKarboPreview();">
                </div>
                <div class="form-group">
                    <label>Protein (g)</label>
                    <input type="number" step="0.1" class="form-control" id="f_protein" value="${state.protein}" oninput="state.proteinSumber='manual'; updateLemakKarboPreview();">
                </div>
                ${macroFieldsRow}
            </div>
            <div id="proteinManualInfo"></div>

            <div class="form-row">
                <div class="form-group">
                    <label>Cairan</label>
                    <input type="text" class="form-control" id="f_cairan" value="${state.cairan ?? ''}">
                </div>
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" class="form-control" id="f_tanggal" value="${state.tanggal}">
                </div>
            </div>

            <div class="wizard-actions">
                <span></span>
                <button type="button" class="btn" onclick="saveStep1(); goStep(2);">Lanjut &rarr;</button>
            </div>
        `;

        document.getElementById('f_pasien').addEventListener('change', onPasienChange);
        document.getElementById('f_standar').addEventListener('change', function () {
            // Dropdown ini otomatis dinonaktifkan (lihat renderPasienInfo) kalau
            // pasiennya sudah punya rujukan Kategori Diagnosis Gizi, jadi handler
            // ini hanya pernah jalan untuk pasien TANPA rujukan diagnosis apa pun.
            const s = NM.standarKaloris.find(x => x.id == this.value);
            if (!s) return;

            document.getElementById('f_kalori').value = s.kalori;
            document.getElementById('f_protein').value = s.protein;
            const lemakPersenEl = document.getElementById('f_lemak_persen');
            if (lemakPersenEl) lemakPersenEl.value = fmt1(lemakGramKePersen(s.lemak, s.kalori));
            state.energiSumber = 'otomatis';
            state.energiMetode = 'standar';
            state.proteinSumber = 'otomatis';
            updateLemakKarboPreview();
            renderEnergiMetodeBox();
        });

        renderPasienInfo();
        renderDiagnosisGiziInfo();
        renderBbAcuanBox();
        renderEnergiMetodeBox();
        renderProteinManualBox();
        renderModifikasiDietInfo();
        updateLemakKarboPreview();
    }

    // Kotak Berat Badan Acuan — dipakai bareng oleh saran Kategori Diagnosis
    // Gizi (di renderDiagnosisGiziInfo) dan Energi Manual kkal/kgBB di bawah.
    // Ditampilkan untuk SEMUA pasien terpilih, bukan cuma yang punya rujukan
    // diagnosis, karena Energi Manual perlu BB acuan berapa pun diagnosisnya.
    function renderBbAcuanBox() {
        const box = document.getElementById('bbAcuanInfo');
        if (!box) return;
        const p = getPasienTerpilih();
        if (!p) { box.innerHTML = ''; return; }

        const basisTerpilih = state.bbBasis || 'aktual';

        box.innerHTML = `<div class="form-group" style="margin-top:10px;max-width:340px;">
            <label style="font-size:12.5px;">Berat Badan Acuan (untuk kkal/kgBB &amp; g/kgBB)</label>
            <select class="form-control" id="f_bb_basis" onchange="onBbBasisChange(this.value)">
                <option value="aktual" ${basisTerpilih === 'aktual' ? 'selected' : ''}>BB Aktual${p.bb ? ' (' + fmt1(p.bb) + ' kg)' : ''}</option>
                <option value="ideal" ${basisTerpilih === 'ideal' ? 'selected' : ''}>BB Ideal (Broca)${p.bb_ideal ? ' (' + fmt1(p.bb_ideal) + ' kg)' : ''}</option>
                <option value="adjusted" ${basisTerpilih === 'adjusted' ? 'selected' : ''}>BB Adjusted${p.bb_adjusted ? ' (' + fmt1(p.bb_adjusted) + ' kg)' : ''}</option>
                <option value="manual" ${basisTerpilih === 'manual' ? 'selected' : ''}>Input manual (pertimbangan klinis)</option>
            </select>
            ${basisTerpilih === 'manual' ? `<input type="number" step="0.1" class="form-control" id="f_bb_manual" style="margin-top:6px;" placeholder="BB acuan manual (kg)" value="${state.bbAcuanManual}" oninput="onBbManualInput(this.value)">` : ''}
            <div class="form-hint">Defaultnya BB Aktual — bisa diganti ke Ideal/Adjusted/manual sesuai kondisi klinis pasien saat ini.</div>
        </div>`;
    }

    function onBbBasisChange(value) {
        state.bbBasis = value;
        renderBbAcuanBox();
        renderDiagnosisGiziInfo(true);
        renderEnergiMetodeBox();
        renderProteinManualBox();
    }

    function onBbManualInput(value) {
        state.bbAcuanManual = value;
        renderDiagnosisGiziInfo();
        renderEnergiMetodeBox();
        renderProteinManualBox();
    }

    // Metode Perhitungan Energi — Energi Manual (kkal/kgBB x BB Acuan) dan
    // Energi Basal x Faktor Stres ditampilkan BERDAMPINGAN supaya bisa
    // dibandingkan sebelum dipilih, tapi cuma SATU yang boleh aktif menulis
    // ke field Kalori (ditandai lewat radio & state.energiMetode) — sesuai
    // permintaan revisi supaya user tidak mencampur dua metode sekaligus.
    // Standar Kalori & rujukan Kategori Diagnosis Gizi TIDAK ikut grup ini.
    function renderEnergiMetodeBox() {
        const box = document.getElementById('energiMetodeBox');
        if (!box) return;
        const p = getPasienTerpilih();
        if (!p) { box.innerHTML = ''; return; }

        const basisTerpilih = state.bbBasis || 'aktual';
        const bbTerpilih = bbUntukBasis(p, basisTerpilih);
        const preset = [25, 30, 35];
        const metode = state.energiMetode;

        const previewManual = (bbTerpilih && num(state.energiManualKkalPerKgbb))
            ? num(state.energiManualKkalPerKgbb) * bbTerpilih : null;

        const fStres = (NM.faktorStres || []).find(f => String(f.id) === String(state.faktorStresId || ''));
        const previewBasal = (fStres && p.energi_basal) ? p.energi_basal * fStres.nilai : null;

        const faktorStresOptions = `<option value="">-- pilih faktor stres/aktivitas --</option>` +
            (NM.faktorStres || []).map(f => `<option value="${f.id}" ${String(f.id) === String(state.faktorStresId || '') ? 'selected' : ''}>${f.nama} (${fmt2(f.nilai)})</option>`).join('');

        const panelManualStyle = (metode && metode !== 'manual_kkal_kgbb') ? 'opacity:.55;' : '';
        const panelBasalStyle = (metode && metode !== 'basal_stres') ? 'opacity:.55;' : '';

        box.innerHTML = `<div class="form-group" style="margin-top:10px;">
            <label style="font-size:12.5px;">Metode Perhitungan Energi — pilih SATU untuk dipakai (kotak lain tetap tampil sebagai pembanding)</label>
            <div style="display:flex;gap:14px;flex-wrap:wrap;">
                <div style="flex:1;min-width:280px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;${panelManualStyle}">
                    <label class="checkbox-row" style="font-weight:600;font-size:13px;">
                        <input type="radio" name="energiMetodeRadio" value="manual_kkal_kgbb" ${metode === 'manual_kkal_kgbb' ? 'checked' : ''} onchange="pilihEnergiMetode('manual_kkal_kgbb')">
                        Energi Manual (kkal/kgBB &times; ${labelBasisBb(basisTerpilih)}${bbTerpilih ? ' ' + fmt1(bbTerpilih) + ' kg' : ''})
                    </label>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;margin-top:6px;">
                        ${preset.map(v => `<button type="button" class="btn btn-outline btn-sm" onclick="terapkanEnergiManual(${v})">${v} kkal/kgBB</button>`).join('')}
                        <input type="number" step="0.1" style="width:100px;" class="form-control" id="f_energi_manual_custom" placeholder="custom" value="${state.energiManualKkalPerKgbb}">
                        <button type="button" class="btn btn-outline btn-sm" onclick="terapkanEnergiManual(num(document.getElementById('f_energi_manual_custom').value))">Terapkan</button>
                    </div>
                    ${previewManual !== null ? `<div class="form-hint" style="margin-top:4px;">Preview: &asymp; <b>${fmt1(previewManual)} kkal</b></div>` : ''}
                </div>
                <div style="flex:1;min-width:280px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;${panelBasalStyle}">
                    <label class="checkbox-row" style="font-weight:600;font-size:13px;">
                        <input type="radio" name="energiMetodeRadio" value="basal_stres" ${metode === 'basal_stres' ? 'checked' : ''} onchange="pilihEnergiMetode('basal_stres')">
                        Energi Basal &times; Faktor Stres/Aktivitas
                    </label>
                    <select class="form-control" id="f_faktor_stres" style="margin-top:6px;" onchange="onFaktorStresChange(this.value)">${faktorStresOptions}</select>
                    <div class="form-hint" id="energiBasalHint">${p.energi_basal ? `Energi Basal (Harris-Benedict) pasien ini: ${fmt1(p.energi_basal)} kkal` : 'Pilih pasien dengan BB/TB/usia terisi untuk menampilkan Energi Basal.'}</div>
                    ${previewBasal !== null ? `<div class="form-hint" style="margin-top:4px;">Preview: &asymp; <b>${fmt1(previewBasal)} kkal</b></div>` : ''}
                </div>
            </div>
        </div>`;
    }

    function pilihEnergiMetode(metode) {
        state.energiMetode = metode;
        const p = getPasienTerpilih();

        if (metode === 'basal_stres') {
            const fStres = (NM.faktorStres || []).find(f => String(f.id) === String(state.faktorStresId || ''));
            if (fStres && p && p.energi_basal) {
                document.getElementById('f_kalori').value = Math.round(p.energi_basal * fStres.nilai);
                state.energiSumber = 'otomatis';
                updateLemakKarboPreview();
            }
        } else if (metode === 'manual_kkal_kgbb') {
            const bbTerpilih = bbUntukBasis(p, state.bbBasis || 'aktual');
            if (bbTerpilih && num(state.energiManualKkalPerKgbb)) {
                document.getElementById('f_kalori').value = Math.round(num(state.energiManualKkalPerKgbb) * bbTerpilih);
                state.energiSumber = 'manual';
                updateLemakKarboPreview();
            }
        }

        renderEnergiMetodeBox();
    }

    function onFaktorStresChange(value) {
        state.faktorStresId = value || null;
        pilihEnergiMetode('basal_stres');
    }

    function terapkanEnergiManual(kkalPerKgbb) {
        const p = getPasienTerpilih();
        const bbTerpilih = bbUntukBasis(p, state.bbBasis || 'aktual');
        if (!kkalPerKgbb || !bbTerpilih) { alert('Pilih pasien (dengan BB acuan terisi) dan isi angka kkal/kgBB terlebih dahulu.'); return; }

        state.energiManualKkalPerKgbb = kkalPerKgbb;
        state.energiMetode = 'manual_kkal_kgbb';
        state.energiSumber = 'manual';
        document.getElementById('f_kalori').value = Math.round(kkalPerKgbb * bbTerpilih);
        updateLemakKarboPreview();
        renderEnergiMetodeBox();
    }

    // Protein Manual: g/kgBB (preset atau custom) x BB pilihan SENDIRI —
    // sengaja independen dari BB Acuan Energi di atas, karena basis protein
    // bisa berbeda secara klinis (mis. energi pakai BB Adjusted tapi protein
    // pakai BB Aktual pada pasien obesitas dengan gangguan ginjal).
    function renderProteinManualBox() {
        const box = document.getElementById('proteinManualInfo');
        if (!box) return;
        const p = getPasienTerpilih();
        if (!p) { box.innerHTML = ''; return; }

        const basisTerpilih = state.proteinBbBasis || state.bbBasis || 'aktual';
        const bbTerpilih = bbUntukBasis(p, basisTerpilih);
        const preset = [0.8, 1.0, 1.2, 1.5, 2.0];

        box.innerHTML = `<div class="form-group" style="margin-top:6px;max-width:560px;">
            <label style="font-size:12.5px;">Atau Protein Manual (g/kgBB &times; BB pilihan — boleh beda dari BB Acuan Energi, sesuai pertimbangan klinis)</label>
            <select class="form-control" id="f_protein_bb_basis" style="max-width:260px;margin-bottom:6px;" onchange="onProteinBbBasisChange(this.value)">
                <option value="aktual" ${basisTerpilih === 'aktual' ? 'selected' : ''}>BB Aktual${p.bb ? ' (' + fmt1(p.bb) + ' kg)' : ''}</option>
                <option value="ideal" ${basisTerpilih === 'ideal' ? 'selected' : ''}>BB Ideal${p.bb_ideal ? ' (' + fmt1(p.bb_ideal) + ' kg)' : ''}</option>
                <option value="adjusted" ${basisTerpilih === 'adjusted' ? 'selected' : ''}>BB Adjusted${p.bb_adjusted ? ' (' + fmt1(p.bb_adjusted) + ' kg)' : ''}</option>
            </select>
            <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                ${preset.map(v => `<button type="button" class="btn btn-outline btn-sm" onclick="terapkanProteinManual(${v})">${v} g/kgBB</button>`).join('')}
                <input type="number" step="0.01" style="width:100px;" class="form-control" id="f_protein_manual_custom" placeholder="custom" value="${state.proteinManualGPerKgbb}">
                <button type="button" class="btn btn-outline btn-sm" onclick="terapkanProteinManual(num(document.getElementById('f_protein_manual_custom').value))">Terapkan</button>
            </div>
            ${state.proteinSumber === 'manual_gkgbb' ? `<div class="form-hint txt-green">Protein memakai metode manual: ${fmt1(state.proteinManualGPerKgbb)} g/kgBB &times; ${labelBasisBb(basisTerpilih)}${bbTerpilih ? ' (' + fmt1(bbTerpilih) + ' kg)' : ''}.</div>` : ''}
        </div>`;
    }

    function onProteinBbBasisChange(value) {
        state.proteinBbBasis = value;
        renderProteinManualBox();
    }

    function terapkanProteinManual(gPerKgbb) {
        const p = getPasienTerpilih();
        const basis = state.proteinBbBasis || state.bbBasis || 'aktual';
        const bbTerpilih = bbUntukBasis(p, basis);
        if (!gPerKgbb || !bbTerpilih) { alert('Pilih pasien (dengan BB acuan terisi) dan isi angka g/kgBB terlebih dahulu.'); return; }

        state.proteinSumber = 'manual_gkgbb';
        state.proteinManualGPerKgbb = gPerKgbb;
        state.proteinBbBasis = basis;
        document.getElementById('f_protein').value = fmt1(gPerKgbb * bbTerpilih);
        updateLemakKarboPreview();
        renderProteinManualBox();
    }

    function getPasienTerpilih() {
        const id = parseInt(document.getElementById('f_pasien').value, 10);
        return NM.pasiens.find(x => x.id === id) || null;
    }

    function fmt2(n) { n = parseFloat(n); return isFinite(n) ? n.toFixed(2) : '0.00'; }

    function onPasienChange() {
        state.bbBasis = null; // reset ke default (ikut kategori/BB Aktual) saat ganti pasien
        state.proteinBbBasis = null;
        state.faktorStresId = null;
        state.energiMetode = null;
        renderPasienInfo();
        renderDiagnosisGiziInfo();
        renderBbAcuanBox();
        renderEnergiMetodeBox();
        renderProteinManualBox();
        renderModifikasiDietInfo();
    }

    function renderPasienInfo() {
        const box = document.getElementById('pasienInfo');
        const p = getPasienTerpilih();
        const hint = document.getElementById('energiBasalHint');
        if (hint) hint.textContent = (p && p.energi_basal) ? `Energi Basal (Harris-Benedict) pasien ini: ${fmt1(p.energi_basal)} kkal` : 'Pilih pasien dengan BB/TB/usia terisi untuk menampilkan Energi Basal.';

        const standarHint = document.getElementById('standarKaloriHint');
        if (standarHint) {
            const punyaRujukanDiagnosis = ((p?.kategori_diagnosis_gizi_ids) || []).length > 0;
            const selectStandar = document.getElementById('f_standar');
            selectStandar.disabled = punyaRujukanDiagnosis;
            if (punyaRujukanDiagnosis) selectStandar.value = '';
            standarHint.textContent = punyaRujukanDiagnosis
                ? 'Dinonaktifkan — pasien ini sudah punya rujukan Kategori Diagnosis Gizi (lihat kotak di atas), Protein & Lemak mengikuti rujukan itu, bukan preset Standar Kalori.'
                : '';
        }

        if (!p || !p.bmi) { box.innerHTML = ''; return; }
        box.innerHTML = `<div class="info-box">
            <b>BMI:</b> ${fmt1(p.bmi)} (${p.bmi_kategori}) &nbsp;|&nbsp;
            <b>BB Ideal:</b> ${fmt1(p.bb_ideal)} kg &nbsp;|&nbsp;
            <b>BB Adjusted:</b> ${fmt1(p.bb_adjusted)} kg
        </div>`;
    }

    // Berat badan acuan sesuai basis yang dipilih (lihat renderBbAcuanBox).
    function bbUntukBasis(p, basis) {
        if (basis === 'manual') return num(state.bbAcuanManual) || null;
        if (basis === 'ideal') return p.bb_ideal;
        if (basis === 'adjusted') return p.bb_adjusted;
        return p.bb;
    }

    function titikTengah(min, max) {
        min = parseFloat(min);
        max = parseFloat(max);
        if (!isFinite(min)) return null;
        return isFinite(max) ? (min + max) / 2 : min;
    }

    // Protein acuan (g/kgBB) — pakai kolom protein_default kalau diisi (nilai
    // rujukan klinis, bisa beda dari sekadar rata-rata min-max, mis. Kanker:
    // min>1.0, default 1.2, max 1.5), fallback ke titik tengah kalau kosong
    // (baris lama yang belum punya protein_default).
    function proteinAcuan(k) {
        const def = parseFloat(k.protein_default);
        return isFinite(def) ? def : titikTengah(k.protein_min, k.protein_max);
    }

    function labelBasisBb(basis) {
        return basis === 'ideal' ? 'BB Ideal' : (basis === 'adjusted' ? 'BB Adjusted' : 'BB Aktual');
    }

    // Tampilkan rujukan Kategori Diagnosis Gizi milik pasien terpilih. Kalau cuma
    // 1 kategori, Protein & Lemak (%) langsung disarankan otomatis (tetap bisa
    // diedit manual). Kalau lebih dari 1 (kasus yang sering terjadi — pasien
    // dengan diagnosis ganda), TIDAK ada saran otomatis sama sekali — hanya
    // ditampilkan sebagai rujukan, nutrisionis yang menggabungkan sendiri
    // angka finalnya sesuai penilaian klinis.
    //
    // Basis Berat Badan (Aktual/Ideal/Adjusted) defaultnya ikut pengaturan
    // kategori, tapi bisa dipilih ulang manual lewat dropdown — kondisi klinis
    // pasien saat itu yang menentukan basis mana yang paling tepat, bukan
    // mutlak ikut ketetapan kategori.
    function renderDiagnosisGiziInfo(paksaUpdateProtein) {
        const box = document.getElementById('diagnosisGiziInfo');
        const p = getPasienTerpilih();
        const kategoriIds = p?.kategori_diagnosis_gizi_ids || [];
        const daftar = (NM.kategoriDiagnosisGizis || []).filter(k => kategoriIds.includes(k.id));

        if (!p || daftar.length === 0) { box.innerHTML = ''; return; }

        if (!state.bbBasis) state.bbBasis = daftar.length === 1 ? daftar[0].basis_bb : 'aktual';
        const basisTerpilih = state.bbBasis;
        const bbTerpilih = bbUntukBasis(p, basisTerpilih);

        const rentang = (min, max, satuan) => {
            if (min === null || min === undefined) return null;
            return max ? `${fmt1(min)}–${fmt1(max)}${satuan}` : `${fmt1(min)}${satuan}`;
        };

        const baris = daftar.map(k => {
            const proteinTeks = (k.protein_max ? `${fmt2(k.protein_min)}–${fmt2(k.protein_max)}` : fmt2(k.protein_min))
                + (k.protein_default !== null && k.protein_default !== undefined ? ` (default ${fmt2(k.protein_default)})` : '');
            const lemakTeks = k.lemak_persen_max ? `${fmt1(k.lemak_persen_min)}–${fmt1(k.lemak_persen_max)}%` : `${fmt1(k.lemak_persen_min)}%`;
            const energiTeks = rentang(k.energi_kkal_per_kgbb_min, k.energi_kkal_per_kgbb_max, ' kkal/kgBB');
            const karboTeks = rentang(k.karbo_persen_min, k.karbo_persen_max, '%');
            const seratTeks = rentang(k.serat_g_per_hari_min, k.serat_g_per_hari_max, ' g/hari');
            const cairanTeks = rentang(k.cairan_ml_per_kgbb_min, k.cairan_ml_per_kgbb_max, ' mL/kgBB');

            const energiDihitung = (bbTerpilih && k.energi_kkal_per_kgbb_min)
                ? titikTengah(k.energi_kkal_per_kgbb_min, k.energi_kkal_per_kgbb_max) * bbTerpilih : null;
            const proteinDihitung = bbTerpilih ? proteinAcuan(k) * bbTerpilih : null;

            return `<div style="margin-top:8px;padding-top:8px;border-top:1px dashed rgba(0,0,0,.12);">
                <b>${k.nama}</b>${k.diet_dasar ? ` <span style="opacity:.7;">(Diet Dasar: ${k.diet_dasar})</span>` : ''}${k.rujukan ? ` <span style="opacity:.7;">[${k.rujukan}]</span>` : ''}
                <div style="font-size:12.5px;margin-top:2px;">
                    ${energiTeks ? `Energi ${energiTeks}` : 'Energi: pakai cara lain (Energi Basal atau manual)'} &middot;
                    Protein ${proteinTeks} g/kgBB &middot; Lemak ${lemakTeks}
                    ${karboTeks ? ` &middot; Karbo ${karboTeks}` : ''}
                    ${seratTeks ? ` &middot; Serat ${seratTeks}` : ''}
                    ${cairanTeks ? ` &middot; Cairan ${cairanTeks}` : ''}
                </div>
                ${(energiDihitung !== null || proteinDihitung !== null) ? `<div style="font-size:12.5px;margin-top:2px;">&rarr; Pakai ${labelBasisBb(basisTerpilih)} (${fmt1(bbTerpilih)} kg):
                    ${energiDihitung !== null ? ` saran Kalori &asymp; <b>${fmt1(energiDihitung)} kkal</b>` : ''}${(energiDihitung !== null && proteinDihitung !== null) ? ',' : ''}
                    ${proteinDihitung !== null ? ` saran Protein &asymp; <b>${fmt1(proteinDihitung)} g</b>` : ''}
                </div>` : ''}
                ${k.catatan ? `<div style="font-size:12.5px;opacity:.8;margin-top:2px;">${k.catatan}</div>` : ''}
            </div>`;
        }).join('');

        if (daftar.length === 1) {
            const k = daftar[0];
            const energiSaran = (bbTerpilih && k.energi_kkal_per_kgbb_min)
                ? titikTengah(k.energi_kkal_per_kgbb_min, k.energi_kkal_per_kgbb_max) * bbTerpilih : null;
            const proteinSaran = bbTerpilih ? proteinAcuan(k) * bbTerpilih : null;
            const lemakSaran = titikTengah(k.lemak_persen_min, k.lemak_persen_max);

            if (energiSaran !== null && (paksaUpdateProtein || !document.getElementById('f_kalori').value)) {
                document.getElementById('f_kalori').value = Math.round(energiSaran);
                state.energiSumber = 'otomatis';
                state.energiMetode = 'diagnosis';
            }
            if (proteinSaran !== null && (paksaUpdateProtein || !document.getElementById('f_protein').value)) {
                document.getElementById('f_protein').value = fmt1(proteinSaran);
                state.proteinSumber = 'otomatis';
            }
            const lemakPersenEl = document.getElementById('f_lemak_persen');
            if (lemakSaran !== null && lemakPersenEl && !lemakPersenEl.value) {
                lemakPersenEl.value = fmt1(lemakSaran);
            }
            updateLemakKarboPreview();
            if (document.getElementById('energiMetodeBox')) renderEnergiMetodeBox();

            box.innerHTML = `<div class="info-box">
                <b>Rujukan Diagnosis Gizi (1 diagnosis — Kalori, Protein &amp; Lemak disarankan otomatis, tetap bisa diedit):</b>
                ${baris}
            </div>`;
        } else {
            box.innerHTML = `<div class="info-box" style="background:#fdecea;">
                <b>⚠️ Pasien punya ${daftar.length} diagnosis sekaligus — TIDAK ada saran otomatis mengisi field.</b>
                Pilih Berat Badan Acuan di atas untuk bantu lihat perkiraan tiap diagnosis, lalu tentukan sendiri angka final Kalori, Protein &amp; Lemak:
                ${baris}
            </div>`;
        }
    }

    // Tampilkan label Modifikasi Diet milik pasien terpilih (mis. Rendah Garam,
    // Rendah Purin) beserta rekomendasi bahan makanannya — murni referensi teks,
    // TIDAK mempengaruhi hitungan Kalori/Protein/Lemak/Karbo sama sekali.
    function renderModifikasiDietInfo() {
        const box = document.getElementById('modifikasiDietInfo');
        const p = getPasienTerpilih();
        const ids = p?.modifikasi_diet_ids || [];
        const daftar = (NM.modifikasiDiets || []).filter(m => ids.includes(m.id));

        if (!p || daftar.length === 0) { box.innerHTML = ''; return; }

        const badges = daftar.map(m => `<span class="badge badge-gray" style="margin:2px 4px 2px 0;">${m.nama}</span>`).join('');
        const detail = daftar.map(m => `<div style="margin-top:8px;padding-top:8px;border-top:1px dashed rgba(0,0,0,.12);font-size:12.5px;">
            <b>${m.nama}</b><br>
            ${m.makanan_pokok ? `Makanan Pokok: ${m.makanan_pokok}<br>` : ''}
            ${m.protein_hewani ? `Protein Hewani: ${m.protein_hewani}<br>` : ''}
            ${m.protein_nabati ? `Protein Nabati: ${m.protein_nabati}<br>` : ''}
            ${m.sayuran ? `Sayuran: ${m.sayuran}<br>` : ''}
            ${m.buah ? `Buah: ${m.buah}<br>` : ''}
            ${m.lemak ? `Lemak: ${m.lemak}<br>` : ''}
            ${m.keterangan ? `<span style="opacity:.8;">${m.keterangan}</span>` : ''}
        </div>`).join('');

        box.innerHTML = `<div class="info-box">
            <b>Modifikasi Diet pasien ini:</b> ${badges}
            <div class="form-hint">Label pembatasan makanan — tidak mempengaruhi hitungan Kalori/Protein/Lemak, cukup jadi acuan pemilihan bahan.</div>
            ${detail}
        </div>`;
    }

    function saveStep1() {
        state.pasien_id = parseInt(document.getElementById('f_pasien').value, 10) || null;
        state.kalori = document.getElementById('f_kalori').value;
        state.protein = document.getElementById('f_protein').value;

        const kalori = num(state.kalori), protein = num(state.protein);

        if (state.macroPriority === 'karbo' && document.getElementById('f_karbo_persen')) {
            const persen = num(document.getElementById('f_karbo_persen').value);
            const karboGram = kalori * persen / 100 / 4;
            const lemakGram = (kalori - protein * 4 - karboGram * 4) / 9;
            state.karbo = kalori ? karboGram.toFixed(1) : '';
            state.lemak = kalori ? lemakGram.toFixed(1) : '';
        } else if (document.getElementById('f_lemak_persen')) {
            const persen = num(document.getElementById('f_lemak_persen').value);
            const lemakGram = kalori * persen / 100 / 9;
            const karboGram = (kalori - protein * 4 - lemakGram * 9) / 4;
            state.lemak = kalori ? lemakGram.toFixed(1) : '';
            state.karbo = kalori ? karboGram.toFixed(1) : '';
        }

        state.cairan = document.getElementById('f_cairan').value;
        state.tanggal = document.getElementById('f_tanggal').value;
        state.bbAcuanManual = state.bbBasis === 'manual' ? (num(state.bbAcuanManual) || null) : null;
    }

    /* ---------- STEP 2 ---------- */
    function renderStep2() {
        const totalPersen = state.slots.reduce((a, s) => a + num(s.persen), 0);
        const rows = state.slots.map((s, i) => `
            <tr>
                <td style="text-align:left;">${s.nama}</td>
                <td>${s.jam ?? '-'}</td>
                <td><input type="number" step="0.01" class="persen-input" value="${s.persen}" oninput="onPersenChange(${i}, this.value)"></td>
                <td>${fmt1(num(state.kalori) * num(s.persen) / 100)}</td>
                <td><button type="button" class="btn btn-danger btn-sm" onclick="removeSlot(${i})" ${state.slots.length <= 1 ? 'disabled' : ''}>Hapus</button></td>
            </tr>
        `).join('');

        const dipakai = state.slots.map(s => s.waktu_makan_id).filter(x => x !== null && x !== undefined);
        const tersedia = NM.waktuMakans.filter(w => !dipakai.includes(w.id));
        const addOptions = tersedia.map(w => `<option value="${w.id}">${w.nama}</option>`).join('');

        const persenClass = Math.abs(totalPersen - 100) < 0.05 ? 'txt-green' : 'txt-red';
        const persenIcon = Math.abs(totalPersen - 100) < 0.05 ? '✓' : '✗';

        document.getElementById('step2').innerHTML = `
            <table class="tbl">
                <thead>
                    <tr><th style="text-align:left;">Waktu Makan</th><th>Jam</th><th>Persen (%)</th><th>Energi (kkal)</th><th></th></tr>
                </thead>
                <tbody>${rows}</tbody>
                <tfoot>
                    <tr>
                        <td style="text-align:left;"><strong>Total</strong></td>
                        <td></td>
                        <td class="${persenClass}"><strong>${totalPersen.toFixed(2)}% ${persenIcon}</strong></td>
                        <td><strong>${fmt1(num(state.kalori) * totalPersen / 100)}</strong></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>

            ${tersedia.length > 0 ? `
            <div class="form-row" style="margin-top:14px;align-items:flex-end;">
                <div class="form-group" style="max-width:260px;">
                    <label>Tambah Slot Waktu Makan</label>
                    <select class="form-control" id="f_addSlot">${addOptions}</select>
                </div>
                <div class="form-group" style="flex:0;">
                    <button type="button" class="btn btn-outline" onclick="addSlot()">+ Tambah</button>
                </div>
            </div>` : ''}

            <div class="wizard-actions">
                <button type="button" class="btn btn-secondary" onclick="goStep(1)">&larr; Kembali</button>
                <button type="button" class="btn" onclick="goStep(3)">Lanjut &rarr;</button>
            </div>
        `;
    }

    function onPersenChange(index, value) {
        state.slots[index].persen = parseFloat(value) || 0;

        // Golongan yang porsinya diatur lewat "Total Porsi" (Langkah 3) dihitung
        // ulang otomatis mengikuti persen yang baru di semua slot — bukan cuma
        // slot yang diubah.
        Object.keys(state.totalPorsi).forEach(golonganId => {
            applyTotalPorsi(golonganId, state.totalPorsi[golonganId]);
        });

        // Golongan yang porsinya diisi manual per-slot (tanpa "Total Porsi") tidak
        // punya acuan untuk dihitung ulang proporsinya — tapi slot 0% tetap harus kosong.
        bersihkanPorsiSlotNolPersen();

        renderStep2();
    }

    function addSlot() {
        const select = document.getElementById('f_addSlot');
        const id = parseInt(select.value, 10);
        const w = NM.waktuMakans.find(x => x.id === id);
        if (!w) return;
        state.slots.push({ waktu_makan_id: w.id, nama: w.nama, jam: w.jam, persen: parseFloat(w.persen_default) });
        renderStep2();
    }

    function removeSlot(index) {
        if (state.slots.length <= 1) return;
        state.slots.splice(index, 1);

        Object.keys(state.porsi).forEach(golonganId => {
            const slotMap = state.porsi[golonganId];
            const newMap = {};
            Object.keys(slotMap).forEach(k => {
                const ki = parseInt(k, 10);
                if (ki === index) return;
                newMap[ki < index ? ki : ki - 1] = slotMap[k];
            });
            state.porsi[golonganId] = newMap;
        });

        renderStep2();
    }

    /* ---------- STEP 3 ---------- */
    function getPorsi(golonganId, slotIndex) {
        return num(state.porsi?.[golonganId]?.[slotIndex]);
    }

    // Bagi Total Porsi ke tiap slot waktu makan secara proporsional terhadap
    // persen di Langkah 2, dibulatkan ke kelipatan 0.5. Sisa pembulatan diserap
    // oleh slot BERPERSEN TERAKHIR (bukan sekadar elemen array terakhir) —
    // slot 0% tidak boleh pernah kebagian porsi dari sisa pembulatan ini.
    function distribusikan(total, slots) {
        total = parseFloat(total) || 0;
        const sumPersen = slots.reduce((a, s) => a + num(s.persen), 0);

        if (total <= 0 || sumPersen <= 0 || slots.length === 0) {
            return slots.map(() => 0);
        }

        const hasil = slots.map(s => Math.round((total * (num(s.persen) / sumPersen)) * 2) / 2);

        let idxPenyerap = -1;
        for (let i = slots.length - 1; i >= 0; i--) {
            if (num(slots[i].persen) > 0) { idxPenyerap = i; break; }
        }

        if (idxPenyerap === -1) {
            return slots.map(() => 0);
        }

        const sisa = total - hasil.reduce((a, v, i) => i === idxPenyerap ? a : a + v, 0);
        // Clamp ke 0 — pembulatan sel-sel sebelumnya bisa saja sudah melebihi
        // total (mis. pembagian rata 4x25%), jangan sampai slot penyerap negatif.
        hasil[idxPenyerap] = Math.max(0, Math.round(sisa * 2) / 2);

        return hasil.map((v, i) => num(slots[i].persen) === 0 ? 0 : v);
    }

    function applyTotalPorsi(golonganId, value) {
        const v = parseFloat(value);

        if (!v || v <= 0) {
            delete state.totalPorsi[golonganId];
            delete state.porsi[golonganId];
            return;
        }

        state.totalPorsi[golonganId] = v;
        const hasil = distribusikan(v, state.slots);
        const map = {};
        hasil.forEach((jumlah, i) => { if (jumlah > 0) map[i] = jumlah; });
        state.porsi[golonganId] = map;
    }

    function onTotalPorsiChange(golonganId, value) {
        applyTotalPorsi(golonganId, value);
        renderStep3();
    }

    // Terapkan sebuah Template Porsi ke state, menggantikan seluruh Total Porsi
    // sebelumnya (bukan digabung) — supaya tidak ada sisa porsi dari template
    // lama yang tidak disebut di template baru.
    function applyTemplateData(t, source, kalori) {
        state.totalPorsi = {};
        state.porsi = {};
        Object.keys(t.porsi_per_golongan || {}).forEach(golonganId => {
            applyTotalPorsi(golonganId, t.porsi_per_golongan[golonganId]);
        });
        state.templateSelectedId = t.id;
        state.templateSource = source;
        state.templateAppliedForKalori = kalori;
    }

    function onTemplateChange(templateId) {
        const id = templateId ? parseInt(templateId, 10) : null;
        if (!id) {
            state.templateSelectedId = null;
            state.templateSource = null;
            state.templateAppliedForKalori = null;
            renderStep3();
            return;
        }

        const t = (NM.templatePorsis || []).find(x => x.id == id);
        if (!t) { renderStep3(); return; }

        applyTemplateData(t, 'manual', num(state.kalori));
        renderStep3();
    }

    // Template Porsi dengan kalori_acuan PALING DEKAT dengan target kalori pasien.
    // Template yang punya Kategori/Diagnosis (mis. "Diabetes Melitus", "Ginjal")
    // SENGAJA tidak ikut dicalonkan di sini — template semacam itu cuma boleh
    // dipasang lewat pilihan manual di dropdown, supaya tidak salah terpasang
    // otomatis ke pasien dengan diagnosis berbeda. Hanya template "Umum" (kategori
    // kosong) yang boleh dipasang otomatis.
    // Skor gabungan kalori + protein (selisih relatif, bukan absolut, supaya
    // skala kkal (ratusan) & gram protein (puluhan) sebanding) — 2 pasien
    // kalori sama tapi target protein beda bisa jatuh ke template berbeda
    // kalau tersedia template dengan protein_acuan bervariasi.
    function findNearestTemplate(kalori, protein) {
        const list = (NM.templatePorsis || []).filter(t => t.aktif !== false && t.kalori_acuan && !t.kategori);
        if (!list.length || !kalori) return null;

        let best = null, bestScore = Infinity;
        list.forEach(t => {
            let score = Math.abs(t.kalori_acuan - kalori) / kalori;
            if (protein && t.protein_acuan) {
                score += Math.abs(t.protein_acuan - protein) / protein;
            }
            if (score < bestScore) { bestScore = score; best = t; }
        });
        return best;
    }

    // Jalan tiap kali Langkah 3 dirender. Selama nutrisionis belum PERNAH
    // memilih template secara manual lewat dropdown (templateSource !== 'manual'):
    // - kalau belum ada template/porsi sama sekali -> pasang yang terdekat.
    // - kalau kalori di Langkah 1 berubah sejak template terakhir dipasang ->
    //   cari ulang yang terdekat; kalau ternyata beda dari yang aktif, ganti.
    //   Kalau masih sama, cukup catat kalori terbarunya (porsi/koreksi manual
    //   yang sudah ada tetap dipertahankan).
    function autoTerapkanTemplateJikaPerlu(kalori, protein) {
        if (state.templateSource === 'manual') return;

        const belumPernahAdaTemplate = !state.templateSelectedId;
        const sudahDiisiManualTanpaTemplate = belumPernahAdaTemplate && Object.keys(state.porsi).length > 0;
        if (sudahDiisiManualTanpaTemplate) return;

        const kaloriBerubah = state.templateSource === 'auto' && state.templateAppliedForKalori !== kalori;
        if (!belumPernahAdaTemplate && !kaloriBerubah) return;

        const nearest = findNearestTemplate(kalori, protein);
        if (!nearest) return;

        if (kaloriBerubah && nearest.id === state.templateSelectedId) {
            state.templateAppliedForKalori = kalori;
            return;
        }

        applyTemplateData(nearest, 'auto', kalori);
    }

    function onPorsiChange(golonganId, slotIndex, value) {
        if (num(state.slots[slotIndex]?.persen) === 0) return;

        if (!state.porsi[golonganId]) state.porsi[golonganId] = {};
        const v = parseFloat(value);
        if (!v || v <= 0) {
            delete state.porsi[golonganId][slotIndex];
        } else {
            state.porsi[golonganId][slotIndex] = v;
        }
        renderStep3();
    }

    function renderStep3() {
        const cols = state.slots;
        const kalori = num(state.kalori);
        autoTerapkanTemplateJikaPerlu(kalori, num(state.protein));

        const templateAktif = (NM.templatePorsis || []).find(t => t.id == state.templateSelectedId);
        let templateNotice = '';
        if (templateAktif && state.templateSource === 'auto') {
            const persis = num(templateAktif.kalori_acuan) === kalori;
            const isDraft = /contoh/i.test(templateAktif.nama || '');
            templateNotice = `
                <div class="info-box" style="${isDraft ? 'background:#fdecea;' : ''}">
                    <b>${isDraft ? '⚠️ ' : ''}Porsi otomatis dipakai dari template: ${templateAktif.nama}</b>
                    (kalori acuan ${templateAktif.kalori_acuan} kkal${persis ? '' : `, terdekat dari target ${fmt1(kalori)} kkal`}).
                    ${isDraft
                        ? 'Template ini masih berupa CONTOH/draft, belum berdasarkan acuan resmi — wajib dicek dan disesuaikan sebelum dipakai ke pasien.'
                        : 'Silakan cek kembali; angka porsi di bawah tetap bisa dikoreksi manual per golongan/per sel, atau ganti template lewat dropdown.'}
                </div>`;
        }

        let thead = '<tr><th class="row-label">Golongan</th><th>Total Porsi</th>' +
            cols.map(s => `<th>${s.nama}<br><span style="font-weight:400;">${s.jam ?? ''}</span></th>`).join('') +
            '<th>E (kkal)</th><th>P (g)</th><th>L (g)</th><th>KH (g)</th></tr>';

        let bodyRows = '';
        const totalPerSlot = cols.map(() => 0);
        let totalE = 0, totalP = 0, totalL = 0, totalK = 0;

        NM.golongans.forEach(g => {
            let rowTotalPorsi = 0;
            const cellValues = cols.map((s, i) => {
                const v = getPorsi(g.id, i);
                rowTotalPorsi += v;
                totalPerSlot[i] += v * num(g.energi);
                return v;
            });
            const cells = cellValues.map((v, i) => {
                const nolPersen = num(cols[i].persen) === 0;
                return `<td><input type="number" step="0.5" min="0" class="porsi-input" value="${v || ''}" oninput="onPorsiChange(${g.id}, ${i}, this.value)" ${nolPersen ? 'disabled title="Persen slot ini 0% — tidak bisa diisi porsi"' : ''}></td>`;
            }).join('');

            const targetPorsi = state.totalPorsi[g.id];
            const cocok = targetPorsi ? Math.abs(rowTotalPorsi - targetPorsi) < 0.05 : null;
            const targetClass = cocok === null ? '' : (cocok ? 'txt-green' : 'txt-red');
            const totalPorsiCell = `<td>
                <input type="number" step="0.5" min="0" class="porsi-input ${targetClass}" value="${targetPorsi || ''}" oninput="onTotalPorsiChange(${g.id}, this.value)">
                ${targetPorsi ? `<div style="font-size:11px;" class="${targetClass}">terisi: ${rowTotalPorsi.toFixed(1)}</div>` : ''}
            </td>`;

            const rowE = rowTotalPorsi * num(g.energi);
            const rowP = rowTotalPorsi * num(g.protein);
            const rowL = rowTotalPorsi * num(g.lemak);
            const rowK = rowTotalPorsi * num(g.karbo);
            totalE += rowE; totalP += rowP; totalL += rowL; totalK += rowK;

            bodyRows += `<tr>
                <td class="row-label">${g.nama}${g.sub ? `<small>${g.sub}</small>` : ''}</td>
                ${totalPorsiCell}
                ${cells}
                <td>${rowTotalPorsi ? fmt1(rowE) : '-'}</td>
                <td>${rowTotalPorsi ? fmt1(rowP) : '-'}</td>
                <td>${rowTotalPorsi ? fmt1(rowL) : '-'}</td>
                <td>${rowTotalPorsi ? fmt1(rowK) : '-'}</td>
            </tr>`;
        });

        const targetKalori = num(state.kalori), targetProtein = num(state.protein), targetLemak = num(state.lemak), targetKarbo = num(state.karbo);

        function pct(diffBase, target) { return target > 0 ? Math.abs(diffBase - target) / target * 100 : 0; }
        function cls(diffBase, target) { return pct(diffBase, target) <= 5 ? 'txt-green' : 'txt-red'; }

        const energiSlotRow = `<tr>
            <td class="row-label">Energi Aktual per Slot</td>
            <td></td>
            ${cols.map((s, i) => {
                const targetSlot = targetKalori * num(s.persen) / 100;
                return `<td class="${cls(totalPerSlot[i], targetSlot)}">${fmt1(totalPerSlot[i])}</td>`;
            }).join('')}
            <td colspan="4"></td>
        </tr>`;

        // %Protein & %Lemak dari energi TOTAL aktual, %Karbo = sisanya — mengikuti
        // konvensi worksheet Excel dokter (bukan dari energi hasil konversi makro),
        // supaya ketiganya selalu berjumlah tepat 100%.
        let persenP = 0, persenL = 0, persenK = 0;
        if (totalE > 0) {
            persenP = Math.round(totalP * 4 / totalE * 100);
            persenL = Math.round(totalL * 9 / totalE * 100);
            persenK = 100 - persenP - persenL;
        }

        const totalRow = `<tr>
            <td class="row-label">TOTAL AKTUAL</td>
            <td></td>
            <td colspan="${cols.length}"></td>
            <td class="${cls(totalE, targetKalori)}">${fmt1(totalE)}</td>
            <td class="${cls(totalP, targetProtein)}">${fmt1(totalP)} <small>(${persenP}%)</small></td>
            <td class="${cls(totalL, targetLemak)}">${fmt1(totalL)} <small>(${persenL}%)</small></td>
            <td class="${cls(totalK, targetKarbo)}">${fmt1(totalK)} <small>(${persenK}%)</small></td>
        </tr>`;

        const targetRow = `<tr>
            <td class="row-label">TARGET</td>
            <td></td>
            <td colspan="${cols.length}"></td>
            <td>${fmt1(targetKalori)}</td>
            <td>${fmt1(targetProtein)}</td>
            <td>${fmt1(targetLemak)}</td>
            <td>${fmt1(targetKarbo)}</td>
        </tr>`;

        const templateOptions = `<option value="">-- pilih template (opsional) --</option>` +
            (NM.templatePorsis || []).map(t => `<option value="${t.id}" ${t.id == state.templateSelectedId ? 'selected' : ''}>${t.nama}${t.kalori_acuan ? ' — ' + t.kalori_acuan + ' kkal' : ''}${t.kategori ? ' [' + t.kategori + ']' : ''}</option>`).join('');

        document.getElementById('step3').innerHTML = `
            ${templateNotice}
            <div class="form-group" style="max-width:360px;">
                <label>Pakai Template Porsi</label>
                <select class="form-control" id="f_templatePorsi" onchange="onTemplateChange(this.value)">${templateOptions}</select>
                <div class="form-hint">Mengisi Total Porsi tiap golongan otomatis dari template, lalu sistem membagi ke waktu makan (bisa dikoreksi manual per sel).</div>
            </div>

            <div class="matrix-wrap">
                <table class="matrix">
                    <thead>${thead}</thead>
                    <tbody>${bodyRows}</tbody>
                    <tfoot>${energiSlotRow}${totalRow}${targetRow}</tfoot>
                </table>
            </div>
            <div class="form-hint" style="margin-top:8px;">Isi "Total Porsi" tiap baris golongan dulu (atau pilih template di atas) — sistem otomatis menyarankan pembagian ke tiap waktu makan sesuai persen di Langkah 2. Sel per waktu makan tetap bisa dikoreksi manual.</div>

            <div class="wizard-actions">
                <button type="button" class="btn btn-secondary" onclick="goStep(2)">&larr; Kembali</button>
                <button type="button" class="btn" onclick="submitPerencanaan()">Simpan Perencanaan</button>
            </div>
        `;
    }

    /* ---------- AUTOSAVE DRAFT (localStorage) ---------- */
    // Supaya kalau sesi ketendang (login dari device lain) di tengah pengisian,
    // isian yang belum sempat disimpan ke server tidak hilang total.
    const DRAFT_KEY = 'nutrimenu_draft_perencanaan';

    function saveDraftToStorage() {
        if (state.step === 1 && document.getElementById('f_kalori')) saveStep1();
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
        if (confirm(`Ditemukan draft Perencanaan yang belum tersimpan (dari ${savedAt}). Lanjutkan draft ini?`)) {
            Object.assign(state, parsed.state);
        } else {
            clearDraft();
        }
    }

    function submitPerencanaan() {
        if (!state.pasien_id) { alert('Pilih pasien terlebih dahulu.'); return; }

        const totalPersen = state.slots.reduce((a, s) => a + num(s.persen), 0);
        if (Math.abs(totalPersen - 100) > 0.05) {
            if (!confirm(`Total persentase pembagian kalori saat ini ${totalPersen.toFixed(2)}%, tidak tepat 100%. Tetap lanjutkan?`)) return;
        }

        const adaPorsi = Object.values(state.porsi).some(slotMap => Object.values(slotMap).some(v => num(v) > 0));
        if (!adaPorsi) {
            if (!confirm('Belum ada porsi yang diisi pada langkah 3. Tetap simpan?')) return;
        }

        const payload = {
            pasien_id: state.pasien_id,
            tanggal: state.tanggal,
            kalori: num(state.kalori),
            protein: num(state.protein),
            lemak: num(state.lemak),
            karbo: num(state.karbo),
            bb_acuan_manual: state.bbBasis === 'manual' ? (num(state.bbAcuanManual) || null) : null,
            bb_acuan_sumber: state.bbBasis === 'manual' ? 'manual' : 'otomatis',
            energi_manual_kkal_per_kgbb: state.energiSumber === 'manual' ? (num(state.energiManualKkalPerKgbb) || null) : null,
            energi_sumber: state.energiSumber,
            energi_metode: state.energiMetode || null,
            protein_sumber: state.proteinSumber,
            protein_manual_g_per_kgbb: state.proteinSumber === 'manual_gkgbb' ? (num(state.proteinManualGPerKgbb) || null) : null,
            protein_manual_bb_basis: state.proteinSumber === 'manual_gkgbb' ? (state.proteinBbBasis || null) : null,
            macro_priority: state.macroPriority,
            cairan: state.cairan,
            slots: state.slots,
            porsi: state.porsi,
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
                    alert('Akun Anda tidak punya akses untuk menyimpan Perencanaan Menu. Hubungi admin.');
                    return;
                }
                const msg = data?.errors
                    ? Object.values(data.errors).flat().join('\n')
                    : (data?.message || `Gagal menyimpan perencanaan (kode ${res.status}).`);
                alert(msg);
                return;
            }
            clearDraft();
            window.location = data.redirect;
        })
        .catch(() => alert('Terjadi kesalahan jaringan. Coba lagi.'));
    }

    tryRestoreDraft();
    goStep(state.step);
    setInterval(saveDraftToStorage, 5000);
</script>
@endpush
