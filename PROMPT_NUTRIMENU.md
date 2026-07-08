# PROMPT: Bangun Aplikasi "NutriMenu" — Perencanaan Menu Gizi Pasien

Salin seluruh isi file ini sebagai prompt ke AI coding assistant (VS Code).

---

Bangun aplikasi web **NutriMenu** untuk seorang dokter spesialis gizi klinik, di project Laravel yang SUDAH ADA di folder ini (`C:\laragon\www\nutrimenu`, Laravel 10, PHP 8.1, MySQL via Laragon).

**Catatan kondisi awal:**
- Skeleton Laravel 10 sudah ter-install (composer selesai).
- Migration utama SUDAH DIBUAT di `database/migrations/2026_07_08_000001_create_nutrimenu_tables.php` — berisi seluruh tabel di bawah. Gunakan itu, jangan buat ulang (boleh diperbaiki bila perlu).
- `.env` akan diatur manual oleh saya (database `nutrimenu`). Jangan menjalankan migrate/seed otomatis — cukup siapkan kodenya.

## Konteks Bisnis

Dokter gizi menyusun menu pasien memakai sistem **satuan penukar DBMP** (Daftar Bahan Makanan Penukar): setiap golongan bahan makanan punya nilai gizi baku per 1 porsi penukar. Selama ini dokter menghitung di Excel lalu mengetik lembar "Saran Makan" manual. Aplikasi ini mengotomatisasi alur itu.

**PRINSIP WAJIB #1 — 100% dinamis dari admin.** Tidak boleh ada data yang di-hardcode: golongan penukar & nilai gizinya, bahan makanan & ukuran rumah tangga, standar kalori, slot waktu makan & persentasenya, edukasi, ide masakan, identitas/kop dokter, lokasi & jadwal praktik — SEMUA harus CRUD lewat halaman admin.

**PRINSIP WAJIB #2 — presisi angka.** Dokter akan cross-check hasil dengan software NutriSurvey dan worksheet Excel-nya. Semua perhitungan = porsi × nilai master, tanpa pembulatan tersembunyi (tampilkan 1 desimal).

**PRINSIP WAJIB #3 — minim ketik.** Sebisa mungkin input berupa klik/pilih, bukan ketik.

## Skema Database (sudah ada di migration)

- `pasiens`: nama, usia (smallint), jenis_kelamin enum L/P, bb, tb (decimal), diagnosis, catatan
- `golongans`: nama ("Gol I — Karbohidrat"), sub nullable ("Rendah Lemak"), label_output ("Makanan pokok" — label kategori di lembar cetak), energi/protein/lemak/karbo (nilai per 1 porsi penukar), urutan, aktif
- `bahans`: golongan_id FK, nama, gram (per 1 porsi), urt_jumlah (decimal, bisa di-scale), urt_satuan (string, mis. "sendok makan"), waktu_ids json nullable (null = cocok di semua waktu makan), urutan, aktif
- `waktu_makans`: nama, jam, persen_default, urutan, aktif — slot makan DINAMIS (bisa 5, 6, atau berapa pun)
- `standar_kaloris`: nama, kalori, protein, lemak, karbo, keterangan, urutan, aktif
- `edukasis`: kelompok (kasus: "Umum"/"Diabetes Melitus"/dll), teks, urutan, aktif
- `ide_masakans`: waktu_makan_id nullable FK, teks, urutan, aktif
- `lokasi_praktiks`: nama, alamat, jadwal, urutan, aktif
- `pengaturans`: key unique, value — key-value store
- `perencanaans`: pasien_id FK, tanggal, kalori/protein/lemak/karbo (target), cairan string, slots json ([{waktu_makan_id, nama, jam, persen}] — SNAPSHOT saat dibuat), porsi json ({golongan_id: {slot_index: jumlah_porsi}}), edukasi_ids json, catatan

## Model & Logika

- `Pasien`: accessor `bmi` (bb/(tb/100)²), `bmi_kategori`, `bb_ideal` (Broca: (tb−100) − 10% bila tb ≥ 150 P / 160 L, selain itu tb−100), `bb_adjusted` (BBI + 0.25 × (BB − BBI)). Relasi hasMany Perencanaan.
- `Bahan`: method `urtScaled(float $porsi)` → string URT ter-scale: urt_jumlah × porsi, format pecahan cantik (0.5→"½", 0.33→"⅓", 1.5→"1½", bulat tanpa desimal) + spasi + urt_satuan. Gram juga di-scale: gram × porsi.
- `Pengaturan`: helper statis `Pengaturan::get(key, default)` dan `set(key, value)`.
- Model lain plain (`$guarded = []`, casts json untuk kolom json).

## Autentikasi

Login sederhana (email + password, guard web bawaan). Tanpa registrasi publik. Seed 1 user admin: `admin@nutrimenu.test` / `nutrimenu123`. Semua route lain di belakang middleware auth.

## Halaman (Blade + vanilla JS, TANPA npm/vite build — CSS inline di layout)

Tema: hijau `#1e7a4f` (dark `#155c3b`, light `#e8f4ee`), sidebar kiri gelap berisi menu: Dashboard, Pasien, Perencanaan Menu, Riwayat, Master Data (submenu: Golongan Penukar, Bahan Makanan, Waktu Makan, Standar Kalori, Edukasi, Ide Masakan), Pengaturan. Font Segoe UI. UI berbahasa Indonesia.

1. **Login** — kartu di tengah, logo 🥗 NutriMenu.
2. **Dashboard** — statistik (jumlah pasien, perencanaan bulan ini, jumlah bahan, jumlah edukasi) + tabel pasien terbaru.
3. **Pasien** — list + form (nama ketik; usia number; jenis kelamin pilih; diagnosis ketik; BB & TB number). Setelah BB+TB terisi tampilkan badge BMI / BB ideal / BB adjusted (JS live). Tombol per baris: "Buat Perencanaan".
4. **Perencanaan Menu — wizard 3 langkah** (satu halaman, step via JS):
   - **Langkah 1 — Kebutuhan Gizi**: pilih pasien (dropdown, terisi bila datang dari tombol pasien; tampilkan BMI dkk), dropdown "Ambil dari standar" (isi otomatis kalori/protein/lemak/karbo dari `standar_kaloris`, tetap bisa diedit — custom penuh), input kalori/protein/lemak/karbo + cairan (default "1,5-2 liter/hari", editable), tanggal (default hari ini).
   - **Langkah 2 — Pembagian Kalori**: tabel slot dari `waktu_makans` aktif (persen prefill dari persen_default, editable; bisa hapus slot dan tambah slot dari daftar). Kolom kkal = kalori × persen. Baris total: validasi persen = 100% (hijau ✓ / merah).
   - **Langkah 3 — Distribusi Porsi**: matriks baris = golongan aktif (urut `urutan`), kolom = slot terpilih. Input porsi step 0.5 (boleh desimal). Kolom kanan: total porsi, E, P, L, KH per golongan. Dua baris bawah: **Total** (E/P/L/KH aktual, plus energi aktual per slot) dan **Target**. Warna: hijau bila selisih ≤ 5% target, merah bila lebih. Tampilkan persentase makro (P/L/KH % dari energi). Semua hitung live via JS.
   - Submit POST JSON → simpan `perencanaans` → redirect ke halaman hasil.
5. **Hasil Perencanaan** (`/perencanaan/{id}`) — ringkasan target vs aktual; **checklist edukasi** dikelompokkan per `kelompok` (accordion); textarea catatan; tombol Simpan; tombol **"Cetak Saran Makan"** → buka `/perencanaan/{id}/cetak` tab baru.
6. **Cetak Saran Makan** (`/perencanaan/{id}/cetak`) — halaman HTML A4 print-ready (auto `window.print()` opsional lewat tombol). **Logika generate**: untuk tiap slot, untuk tiap golongan berporsi > 0 di slot itu → tampilkan satu baris kategori: chip label = `golongan.label_output`, isi = daftar `bahans` aktif golongan tsb (filter `waktu_ids` bila diisi) dipisah " / ", tiap bahan ditulis "Nama (gram_ter-scale g / URT ter-scale)". Porsi 2 → gram & URT dikali 2. Di akhir tiap slot: "Ide masakan" (ambil `ide_masakans` untuk waktu tsb, pilih acak-stabil atau pertama). Setelah semua slot: kotak "Catatan / Edukasi" (butir edukasi terpilih + catatan). **Desain: "Opsi A — Modern Segar"**: header gradasi hijau berisi nama dokter (dari `pengaturans.nama_dokter`) + subtitle (`pengaturans.gelar_sub`) + tanggal terbit; kartu info pasien + 3 kartu kecil (Energi/Protein/Air putih); kartu per slot dengan header bar hijau (nama slot + jam) dan chip kategori berwarna; footer 3 kolom `lokasi_praktiks` aktif. Print CSS: `@page size A4; margin 12mm`, `-webkit-print-color-adjust: exact`, `break-inside: avoid` per kartu. Sertakan keterangan kecil: "Tanda / berarti pilih salah satu — pilihan dalam satu baris bernilai gizi setara."
7. **Riwayat** — tabel semua perencanaan (tanggal, pasien, diet/diagnosis, kalori) + aksi: Lihat, Cetak, **Duplikat** (copy perencanaan sebagai draft baru untuk kunjungan berikutnya), Hapus.
8. **Master Data** — CRUD untuk 6 master (boleh satu controller generik berbasis config): Golongan Penukar, Bahan Makanan (dropdown golongan, input URT jumlah+satuan), Waktu Makan, Standar Kalori, Edukasi (dropdown kelompok bebas-ketik), Ide Masakan. Semua punya toggle aktif & urutan.
9. **Pengaturan** — form: nama dokter, gelar/subtitle, teks default cairan; CRUD 3+ lokasi praktik (nama, alamat, jadwal).

## Seeder (DatabaseSeeder) — data awal WAJIB akurat

**Golongan penukar (nilai per 1 porsi — sesuai DBMP, sudah diverifikasi dengan Excel dokter):**
| Golongan | sub | label_output | E | P | L | KH |
|---|---|---|---|---|---|---|
| Gol I — Karbohidrat | — | Makanan pokok | 175 | 4 | 0 | 40 |
| Gol II — Lauk Hewani | Rendah Lemak | Lauk hewani | 50 | 7 | 2 | 0 |
| Gol II — Lauk Hewani | Lemak Sedang | Lauk hewani | 75 | 7 | 5 | 0 |
| Gol II — Lauk Hewani | Tinggi Lemak | Lauk hewani | 150 | 7 | 13 | 0 |
| Gol III — Lauk Nabati | — | Lauk nabati | 75 | 5 | 3 | 7 |
| Gol IV — Sayur (B) | — | Sayur | 25 | 1 | 0 | 5 |
| Gol V — Buah & Gula | — | Buah | 50 | 0 | 0 | 12 |
| Gol VI — Susu | Rendah Lemak | Susu | 75 | 7 | 0 | 10 |
| Gol VI — Susu | Lemak Sedang | Susu | 125 | 7 | 6 | 10 |
| Gol VI — Susu | Tinggi Lemak | Susu | 150 | 7 | 10 | 10 |
| Gol VII — Minyak/Lemak | — | Minyak | 50 | 0 | 5 | 0 |
| Gol VIII — Tanpa Kalori | — | Lainnya | 0 | 0 | 0 | 0 |

**Waktu makan (6 slot):** Makan Pagi "07.00 - 08.00" 20% · Selingan Pagi "09.00 - 10.00" 15% · Makan Siang "12.00 - 13.00" 25% · Selingan Sore "15.00 - 16.00" 10% · Makan Malam "18.00 - 19.00" 20% · Selingan Malam "21.00" 10%.

**Bahan makanan contoh** (dari dokumen asli dokter — gram & URT per 1 porsi):
- Gol I: Nasi putih 100 g "6|sendok makan"; Bihun 50 g "0.5|gelas"; Mie 50 g "0.5|gelas"; Kentang 210 g "2|buah sedang"; Ubi 135 g "1|biji sedang"; Roti gandum 70 g "2|iris"; Biskuit 40 g "2|buah besar"; Oatmeal 45 g "2|sendok makan" (3 terakhir: waktu_ids = slot selingan saja)
- Gol II Rendah Lemak: Daging ayam tanpa kulit 40 g "1|potong sedang"; Udang segar 35 g "5|ekor sedang"; Ikan segar 40 g "1|potong sedang"; Teri nasi 20 g "0.33|gelas"
- Gol II Lemak Sedang: Hati ayam 30 g "1|buah sedang"; Hati sapi 35 g "1|potong sedang"; Daging sapi 35 g "1|potong sedang"; Telur ayam 55 g "1|butir"
- Gol III: Tempe 50 g "2|potong sedang"; Tahu 110 g "1|biji besar"; Kacang hijau 20 g "2|sendok makan"; Kacang merah 20 g "2|sendok makan"; Kembang tahu 20 g "1|lembar"; Kacang mete 15 g "1.5|sendok makan"; Kacang almond 15 g "7|biji" (kacang² : slot selingan)
- Gol IV: Daun kelor / Daun katuk / Pokcoy / Bayam / Sawi / Kol / Kangkung — semua 100 g "1|gelas"
- Gol V: Jeruk manis 110 g "1|buah sedang"; Jambu biji 100 g "0.5|buah besar"; Semangka 180 g "1|potong sedang"; Strawberry 215 g "2|buah besar"; Apel 85 g "0.5|buah sedang"; Madu 15 g "0.5|sendok makan"; Gula pasir 13 g "1|sendok makan"; Selai 15 g "0.5|sendok makan"
- Gol VI: Susu sapi 200 g "1|gelas" (Lemak Sedang); Susu skim 200 g "1|gelas" (Rendah Lemak)
- Gol VII: Minyak goreng 5 g "1|sendok teh"; Mentega 15 g "1|sendok makan"; Santan 40 g "0.33|gelas"; Alpukat 60 g "0.5|buah besar"

**Standar kalori contoh:** "AKG 2019 — Perempuan 19-29 th" 2250/60/65/360 · "AKG 2019 — Laki-laki 19-29 th" 2650/65/75/430 · "Paket RS 1200 kkal" 1200/55/40/165 · "Paket RS 1500 kkal" 1500/77/50/185.5 · "Paket RS 1700 kkal" 1700/80/55/215 · "Paket RS 1900 kkal" 1900/85/60/250. (Contoh — dokter akan mengedit sendiri.)

**Edukasi contoh:** Umum: "Batasi cara memasak dengan menggoreng — utamakan ditumis, direbus, dikukus, dipepes, atau dipanggang", "Batasi konsumsi makanan dan minuman manis dan kemasan", "Olahraga ringan 30 menit, 3-5 kali per minggu". Ibu Menyusui: "Minum air putih sedikit-sedikit tapi sering, terutama sebelum dan setelah menyusui", "Konsumsi sumber protein setiap kali makan". Diabetes Melitus: "Pilih makanan dengan indeks glikemik rendah", "Makan teratur, jangan melewatkan waktu makan". Hipertensi: "Batasi garam maksimal 1 sendok teh per hari", "Hindari makanan yang diawetkan/asin".

**Ide masakan contoh:** Makan Pagi: "Nasi + Pepes ikan kembung + Tumis hati ayam + Sayur daun kelor + Jeruk"; Selingan Pagi: "Bubur oatmeal + Alpukat"; Makan Siang: "Bihun ayam sawi + Empal daging + Apel"; Selingan Sore: "Es kacang hijau"; Makan Malam: "Nasi + Tumis teri nasi + Telur orak-arik + Sayur daun katuk + Semangka"; Selingan Malam: "Roti selai + Kacang mete".

**Lokasi praktik (placeholder):** "RSUA" / "Jl. ..., Surabaya" / "Senin-Jumat 08.00-10.00" · "RS ..." / "Jl. ..." / "Senin & Selasa" · "Praktik Mandiri" / "Jl. Dukuh Setro ..., Surabaya" / "Senin-Jumat 18.00-20.30".

**Pengaturan:** nama_dokter = "dr. Widati F, M.Kes, Sp.GK" · gelar_sub = "Spesialis Gizi Klinik" · cairan_default = "1,5-2 liter/hari".

## Batasan Teknis

- JANGAN pakai npm/vite/Tailwind build — semua CSS inline/`<style>` di layout Blade. Boleh CDN-free saja (offline!).
- JANGAN pakai package PDF (dompdf dll) — output cetak = halaman HTML + print CSS (dokter print via browser / Ctrl+P → Save as PDF).
- Aplikasi berjalan offline di localhost (Laragon). Jangan ada request ke internet (font CDN, dsb).
- Validasi server-side di semua form. Flash message sukses/gagal.
- Kode rapi: controller terpisah (Auth, Dashboard, Pasien, Master generik, Perencanaan, Pengaturan), route group middleware auth.

## Definisi Selesai

1. `php artisan migrate --seed` sukses (saya jalankan manual).
2. Login admin → semua menu berfungsi.
3. Alur inti: buat pasien → wizard 3 langkah (angka Total vs Target live & akurat) → simpan → pilih edukasi → cetak Saran Makan (A4 rapi, gram & URT ter-scale porsi).
4. Semua master CRUD berfungsi termasuk toggle aktif & urutan.
5. Tidak ada teks/nilai domain yang hardcoded di view/controller — semua dari database.

Kerjakan bertahap: (1) auth + layout + dashboard, (2) master CRUD + seeder, (3) pasien, (4) wizard perencanaan, (5) hasil + edukasi, (6) halaman cetak, (7) riwayat + pengaturan. Tunjukkan progress tiap tahap.
