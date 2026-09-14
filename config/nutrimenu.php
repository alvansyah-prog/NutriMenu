<?php

use App\Models\Bahan;
use App\Models\BahanMakananUmum;
use App\Models\Edukasi;
use App\Models\FaktorStres;
use App\Models\Golongan;
use App\Models\KategoriDiagnosisGizi;
use App\Models\ModifikasiDiet;
use App\Models\StandarKalori;
use App\Models\TkpiMakanan;
use App\Models\WaktuMakan;

return [

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Master Data
    |--------------------------------------------------------------------------
    |
    | Setiap entri mendefinisikan satu resource master data yang dikelola
    | lewat MasterController generik. Field bertipe "select"/"select_nullable"/
    | "multiselect"/"datalist" akan diisi otomatis dari tabel terkait saat
    | runtime (lihat MasterController::resolveOptions()).
    |
    */

    'master' => [

        'golongan' => [
            'label' => 'Golongan Penukar',
            'model' => Golongan::class,
            'order_by' => 'urutan',
            'fields' => [
                ['key' => 'nama', 'label' => 'Nama Golongan', 'type' => 'text', 'required' => true],
                ['key' => 'sub', 'label' => 'Sub Golongan', 'type' => 'text', 'required' => false, 'placeholder' => 'mis. Rendah Lemak (kosongkan jika tidak ada)'],
                ['key' => 'label_output', 'label' => 'Label di Lembar Cetak', 'type' => 'text', 'required' => true, 'placeholder' => 'mis. Makanan pokok'],
                ['key' => 'energi', 'label' => 'Energi (kkal) / porsi', 'type' => 'number', 'step' => '0.1', 'required' => true],
                ['key' => 'protein', 'label' => 'Protein (g) / porsi', 'type' => 'number', 'step' => '0.1', 'required' => true],
                ['key' => 'lemak', 'label' => 'Lemak (g) / porsi', 'type' => 'number', 'step' => '0.1', 'required' => true],
                ['key' => 'karbo', 'label' => 'Karbohidrat (g) / porsi', 'type' => 'number', 'step' => '0.1', 'required' => true],
                ['key' => 'urutan', 'label' => 'Urutan', 'type' => 'number', 'step' => '1', 'required' => false, 'default' => 0],
            ],
            'columns' => ['nama', 'sub', 'label_output', 'energi', 'protein', 'lemak', 'karbo'],
        ],

        'bahan' => [
            'label' => 'Bahan Makanan',
            'model' => Bahan::class,
            'order_by' => 'urutan',
            'with' => ['golongan', 'tkpiMakanan'],
            'fields' => [
                ['key' => 'golongan_id', 'label' => 'Golongan', 'type' => 'select', 'required' => true],
                ['key' => 'nama', 'label' => 'Nama Bahan', 'type' => 'text', 'required' => true],
                ['key' => 'gram', 'label' => 'Berat (gram) / porsi', 'type' => 'number', 'step' => '0.1', 'required' => false],
                ['key' => 'urt_jumlah', 'label' => 'Jumlah URT / porsi', 'type' => 'number', 'step' => '0.01', 'required' => false, 'placeholder' => 'mis. 0.5 atau 6'],
                ['key' => 'urt_satuan', 'label' => 'Satuan URT', 'type' => 'text', 'required' => false, 'placeholder' => 'mis. sendok makan, potong sedang'],
                ['key' => 'natrium_mg', 'label' => 'Natrium (mg) / porsi', 'type' => 'number', 'step' => '0.1', 'required' => false, 'hint' => 'Opsional — isi kalau datanya ada, dipakai sebagai rujukan saat memilih bahan untuk pasien Rendah Natrium/Hipertensi.'],
                ['key' => 'kalium_mg', 'label' => 'Kalium (mg) / porsi', 'type' => 'number', 'step' => '0.1', 'required' => false, 'hint' => 'Opsional — dipakai sebagai rujukan untuk pasien Rendah Kalium (mis. Gagal Ginjal).'],
                ['key' => 'kolesterol_mg', 'label' => 'Kolesterol (mg) / porsi', 'type' => 'number', 'step' => '0.1', 'required' => false, 'hint' => 'Opsional — dipakai sebagai rujukan untuk pasien Dislipidemia/Kolesterol Tinggi, dan diikutkan di rekap Food Recall.'],
                ['key' => 'tkpi_makanan_id', 'label' => 'Data Gizi Lengkap (TKPI)', 'type' => 'select_nullable', 'required' => false, 'placeholder' => '-- tidak dikaitkan --', 'hint' => 'Opsional — kaitkan ke data TKPI untuk menampilkan vitamin & mineral lengkap (Kalsium, Zat Besi, Vitamin C, dst) di tabel. Boleh dikaitkan bertahap, tidak harus semua bahan sekaligus.'],
                ['key' => 'waktu_ids', 'label' => 'Khusus Waktu Makan', 'type' => 'multiselect', 'required' => false, 'hint' => 'Kosongkan = cocok untuk semua waktu makan'],
                ['key' => 'modifikasi_diet_larangan_ids', 'label' => 'Tidak Cocok untuk Modifikasi Diet', 'type' => 'multiselect', 'required' => false, 'hint' => 'Centang Modifikasi Diet yang HARUS menghindari bahan ini (mis. ikan asin dicentang "Rendah Natrium"). Kosongkan = cocok untuk semua kondisi.'],
                ['key' => 'urutan', 'label' => 'Urutan', 'type' => 'number', 'step' => '1', 'required' => false, 'default' => 0],
            ],
            'columns' => ['nama', 'golongan', 'gram', 'urt', 'natrium_mg', 'kalium_mg', 'kolesterol_mg', 'tkpi_gizi'],
        ],

        'bahan-makanan-umum' => [
            'label' => 'Bahan Makanan Umum',
            'model' => BahanMakananUmum::class,
            'order_by' => 'urutan',
            'with' => ['waktuMakan', 'bahan.golongan'],
            'fields' => [
                ['key' => 'waktu_makan_id', 'label' => 'Waktu Makan', 'type' => 'select', 'required' => true, 'hint' => 'Bahan ini akan otomatis tercentang sebagai pilihan default untuk waktu makan ini di Perencanaan pasien baru.'],
                ['key' => 'bahan_id', 'label' => 'Bahan Makanan', 'type' => 'select', 'required' => true],
                ['key' => 'urutan', 'label' => 'Urutan', 'type' => 'number', 'step' => '1', 'required' => false, 'default' => 0],
            ],
            'columns' => ['waktu_makan', 'bahan'],
        ],

        'tkpi' => [
            'label' => 'TKPI (Tabel Komposisi Pangan Indonesia)',
            'model' => TkpiMakanan::class,
            'order_by' => 'nama',
            'fields' => [
                ['key' => 'kode', 'label' => 'Kode TKPI', 'type' => 'text', 'required' => true],
                ['key' => 'nama', 'label' => 'Nama Bahan', 'type' => 'text', 'required' => true],
                ['key' => 'kategori', 'label' => 'Kategori', 'type' => 'datalist', 'required' => false, 'placeholder' => 'mis. Serealia, Buah, Ikan/Kerang/Udang'],
                ['key' => 'bdd_persen', 'label' => 'BDD (%) — Berat Dapat Dimakan', 'type' => 'number', 'step' => '1', 'required' => false],
                ['key' => 'urt_satuan', 'label' => 'Satuan URT', 'type' => 'text', 'required' => false, 'placeholder' => 'mis. centong, sendok makan, gelas', 'hint' => 'Opsional — isi bersama "Gram per 1 URT" supaya di Food Recall bisa dicatat pakai URT (mis. "1 centong nasi"), bukan cuma gram langsung.'],
                ['key' => 'urt_gram', 'label' => 'Gram per 1 URT', 'type' => 'number', 'step' => '0.1', 'required' => false, 'placeholder' => 'mis. 100', 'hint' => 'Berat (gram) untuk 1 satuan URT di atas, mis. 1 centong nasi = 100 gram.'],
                ['key' => 'sumber_pustaka', 'label' => 'Sumber Pustaka', 'type' => 'text', 'required' => false, 'placeholder' => 'mis. DABM-1964, KZGM-2001'],
                ['key' => 'energi_kkal', 'label' => 'Energi (kkal) / 100g', 'type' => 'number', 'step' => '0.1', 'required' => false],
                ['key' => 'protein_g', 'label' => 'Protein (g) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'lemak_g', 'label' => 'Lemak (g) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'karbohidrat_g', 'label' => 'Karbohidrat (g) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'serat_g', 'label' => 'Serat (g) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'air_g', 'label' => 'Air (g) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'abu_g', 'label' => 'Abu (g) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'kalsium_mg', 'label' => 'Kalsium (mg) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'fosfor_mg', 'label' => 'Fosfor (mg) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'besi_mg', 'label' => 'Besi (mg) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'natrium_mg', 'label' => 'Natrium (mg) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'kalium_mg', 'label' => 'Kalium (mg) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'tembaga_mg', 'label' => 'Tembaga (mg) / 100g', 'type' => 'number', 'step' => '0.001', 'required' => false],
                ['key' => 'seng_mg', 'label' => 'Seng/Zinc (mg) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'retinol_mcg', 'label' => 'Retinol (mcg) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'betakaroten_mcg', 'label' => 'Betakaroten (mcg) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'karotentotal_mcg', 'label' => 'Karoten Total (mcg) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'tiamin_mg', 'label' => 'Tiamin/B1 (mg) / 100g', 'type' => 'number', 'step' => '0.001', 'required' => false],
                ['key' => 'riboflavin_mg', 'label' => 'Riboflavin/B2 (mg) / 100g', 'type' => 'number', 'step' => '0.001', 'required' => false],
                ['key' => 'niasin_mg', 'label' => 'Niasin (mg) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'vitamin_c_mg', 'label' => 'Vitamin C (mg) / 100g', 'type' => 'number', 'step' => '0.01', 'required' => false],
                ['key' => 'urutan', 'label' => 'Urutan', 'type' => 'number', 'step' => '1', 'required' => false, 'default' => 0],
            ],
            'columns' => ['kode', 'nama', 'kategori', 'energi_kkal', 'protein_g', 'lemak_g', 'karbohidrat_g', 'urt_satuan'],
        ],

        'waktu-makan' => [
            'label' => 'Waktu Makan',
            'model' => WaktuMakan::class,
            'order_by' => 'urutan',
            'fields' => [
                ['key' => 'nama', 'label' => 'Nama Waktu Makan', 'type' => 'text', 'required' => true, 'placeholder' => 'mis. Sarapan'],
                ['key' => 'jam', 'label' => 'Jam', 'type' => 'text', 'required' => false, 'placeholder' => 'mis. 07.00 - 08.00'],
                ['key' => 'tipe', 'label' => 'Tipe', 'type' => 'select', 'required' => true, 'options' => [
                    ['value' => 'utama', 'label' => 'Makan Utama'],
                    ['value' => 'selingan', 'label' => 'Selingan'],
                ], 'hint' => 'Menentukan tampilan di lembar cetak: Makan Utama dipisah per kategori, Selingan digabung jadi satu daftar camilan.'],
                ['key' => 'persen_default', 'label' => 'Persen Default (%)', 'type' => 'number', 'step' => '0.01', 'required' => true],
                ['key' => 'urutan', 'label' => 'Urutan', 'type' => 'number', 'step' => '1', 'required' => false, 'default' => 0],
            ],
            'columns' => ['nama', 'jam', 'tipe', 'persen_default'],
        ],

        'standar-kalori' => [
            'label' => 'Standar Kalori',
            'model' => StandarKalori::class,
            'order_by' => 'urutan',
            'fields' => [
                ['key' => 'nama', 'label' => 'Nama Standar', 'type' => 'text', 'required' => true, 'placeholder' => 'mis. AKG 2019 — Perempuan 19-29 th'],
                ['key' => 'kalori', 'label' => 'Kalori (kkal)', 'type' => 'number', 'step' => '1', 'required' => true],
                ['key' => 'protein', 'label' => 'Protein (g)', 'type' => 'number', 'step' => '0.1', 'required' => true],
                ['key' => 'lemak', 'label' => 'Lemak (g)', 'type' => 'number', 'step' => '0.1', 'required' => true],
                ['key' => 'karbo', 'label' => 'Karbohidrat (g)', 'type' => 'number', 'step' => '0.1', 'required' => true],
                ['key' => 'keterangan', 'label' => 'Keterangan', 'type' => 'text', 'required' => false],
                ['key' => 'urutan', 'label' => 'Urutan', 'type' => 'number', 'step' => '1', 'required' => false, 'default' => 0],
            ],
            'columns' => ['nama', 'kalori', 'protein', 'lemak', 'karbo'],
        ],

        'edukasi' => [
            'label' => 'Edukasi',
            'model' => Edukasi::class,
            'order_by' => 'urutan',
            'fields' => [
                ['key' => 'kelompok', 'label' => 'Kelompok / Kasus', 'type' => 'datalist', 'required' => true, 'placeholder' => 'mis. Umum, Diabetes Melitus'],
                ['key' => 'teks', 'label' => 'Teks Edukasi', 'type' => 'textarea', 'required' => true],
                ['key' => 'urutan', 'label' => 'Urutan', 'type' => 'number', 'step' => '1', 'required' => false, 'default' => 0],
            ],
            'columns' => ['kelompok', 'teks'],
        ],

        'kategori-diagnosis-gizi' => [
            'label' => 'Kategori Diagnosis Gizi',
            'model' => KategoriDiagnosisGizi::class,
            'order_by' => 'urutan',
            'fields' => [
                ['key' => 'kelompok', 'label' => 'Kelompok', 'type' => 'datalist', 'required' => false, 'placeholder' => 'mis. A. Endokrin & Metabolik'],
                ['key' => 'nama', 'label' => 'Nama Diagnosis', 'type' => 'text', 'required' => true, 'placeholder' => 'mis. Gagal Ginjal dengan Hemodialisis'],
                ['key' => 'basis_bb', 'label' => 'Basis Berat Badan', 'type' => 'select', 'required' => true, 'options' => [
                    ['value' => 'aktual', 'label' => 'BB Aktual'],
                    ['value' => 'ideal', 'label' => 'BB Ideal'],
                    ['value' => 'adjusted', 'label' => 'BB Adjusted'],
                ], 'hint' => 'Berat badan mana yang dipakai untuk kalikan faktor Energi & Protein per kgBB.'],
                ['key' => 'energi_kkal_per_kgbb_min', 'label' => 'Energi (kkal/kgBB) — batas bawah', 'type' => 'number', 'step' => '0.1', 'required' => false],
                ['key' => 'energi_kkal_per_kgbb_max', 'label' => 'Energi (kkal/kgBB) — batas atas', 'type' => 'number', 'step' => '0.1', 'required' => false, 'hint' => 'Kosongkan kalau nilainya tunggal atau tidak dipakai (mis. energi ditentukan cara lain).'],
                ['key' => 'protein_min', 'label' => 'Protein (g/kgBB) — batas bawah', 'type' => 'number', 'step' => '0.01', 'required' => true],
                ['key' => 'protein_default', 'label' => 'Protein (g/kgBB) — default', 'type' => 'number', 'step' => '0.01', 'required' => false, 'hint' => 'Nilai yang disarankan wizard (kalau kosong, wizard pakai titik tengah batas bawah-atas).'],
                ['key' => 'protein_max', 'label' => 'Protein (g/kgBB) — batas atas', 'type' => 'number', 'step' => '0.01', 'required' => false, 'hint' => 'Kosongkan kalau nilainya tunggal (tidak berupa rentang).'],
                ['key' => 'lemak_persen_min', 'label' => 'Lemak (%) — batas bawah', 'type' => 'number', 'step' => '1', 'required' => true],
                ['key' => 'lemak_persen_max', 'label' => 'Lemak (%) — batas atas', 'type' => 'number', 'step' => '1', 'required' => false, 'hint' => 'Kosongkan kalau nilainya tunggal (tidak berupa rentang).'],
                ['key' => 'karbo_persen_min', 'label' => 'Karbohidrat (%) — batas bawah', 'type' => 'number', 'step' => '1', 'required' => false],
                ['key' => 'karbo_persen_max', 'label' => 'Karbohidrat (%) — batas atas', 'type' => 'number', 'step' => '1', 'required' => false, 'hint' => 'Sekadar rentang rujukan — Karbo di wizard tetap dihitung otomatis sebagai sisa energi.'],
                ['key' => 'serat_g_per_hari_min', 'label' => 'Serat (g/hari) — batas bawah', 'type' => 'number', 'step' => '0.1', 'required' => false],
                ['key' => 'serat_g_per_hari_max', 'label' => 'Serat (g/hari) — batas atas', 'type' => 'number', 'step' => '0.1', 'required' => false],
                ['key' => 'cairan_ml_per_kgbb_min', 'label' => 'Cairan (mL/kgBB) — batas bawah', 'type' => 'number', 'step' => '0.1', 'required' => false],
                ['key' => 'cairan_ml_per_kgbb_max', 'label' => 'Cairan (mL/kgBB) — batas atas', 'type' => 'number', 'step' => '0.1', 'required' => false, 'hint' => 'Kosongkan kalau "Individual" (tidak ada rumus tetap).'],
                ['key' => 'diet_dasar', 'label' => 'Diet Dasar', 'type' => 'text', 'required' => false, 'placeholder' => 'mis. Renal HD, Hati, ICU'],
                ['key' => 'rujukan', 'label' => 'Rujukan', 'type' => 'text', 'required' => false, 'placeholder' => 'mis. ESPEN Cancer, KDIGO/KDOQI'],
                ['key' => 'catatan', 'label' => 'Catatan', 'type' => 'textarea', 'required' => false, 'placeholder' => 'mis. Karbohidrat mengikuti sisa energi'],
                ['key' => 'urutan', 'label' => 'Urutan', 'type' => 'number', 'step' => '1', 'required' => false, 'default' => 0],
            ],
            'columns' => ['kelompok', 'nama', 'basis_bb', 'protein_min', 'protein_default', 'protein_max', 'lemak_persen', 'rujukan'],
        ],

        'modifikasi-diet' => [
            'label' => 'Modifikasi Diet',
            'model' => ModifikasiDiet::class,
            'order_by' => 'urutan',
            'fields' => [
                ['key' => 'nama', 'label' => 'Nama Modifikasi', 'type' => 'text', 'required' => true, 'placeholder' => 'mis. Rendah Natrium'],
                ['key' => 'makanan_pokok', 'label' => 'Makanan Pokok', 'type' => 'textarea', 'required' => false],
                ['key' => 'protein_hewani', 'label' => 'Protein Hewani', 'type' => 'textarea', 'required' => false],
                ['key' => 'protein_nabati', 'label' => 'Protein Nabati', 'type' => 'textarea', 'required' => false],
                ['key' => 'sayuran', 'label' => 'Sayuran', 'type' => 'textarea', 'required' => false],
                ['key' => 'buah', 'label' => 'Buah', 'type' => 'textarea', 'required' => false],
                ['key' => 'lemak', 'label' => 'Lemak', 'type' => 'textarea', 'required' => false],
                ['key' => 'keterangan', 'label' => 'Minuman/Keterangan', 'type' => 'textarea', 'required' => false],
                ['key' => 'urutan', 'label' => 'Urutan', 'type' => 'number', 'step' => '1', 'required' => false, 'default' => 0],
            ],
            'columns' => ['nama', 'keterangan'],
        ],

        'faktor-stres' => [
            'label' => 'Faktor Stres/Aktivitas',
            'model' => FaktorStres::class,
            'order_by' => 'urutan',
            'fields' => [
                ['key' => 'nama', 'label' => 'Nama/Kondisi', 'type' => 'text', 'required' => true, 'placeholder' => 'mis. Aktivitas Sedang, Post-Operasi Mayor'],
                ['key' => 'nilai', 'label' => 'Nilai Faktor', 'type' => 'number', 'step' => '0.01', 'required' => true, 'placeholder' => 'mis. 1.4'],
                ['key' => 'urutan', 'label' => 'Urutan', 'type' => 'number', 'step' => '1', 'required' => false, 'default' => 0],
            ],
            'columns' => ['nama', 'nilai'],
        ],

    ],

];
