<?php

namespace Database\Seeders;

use App\Models\KategoriDiagnosisGizi;
use Illuminate\Database\Seeder;

class KategoriDiagnosisGiziSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            // kelompok, nama, basis_bb, energi_min, energi_max, protein_min, protein_max, lemak_min, lemak_max, karbo_min, karbo_max, serat_min, serat_max, cairan_min, cairan_max, diet_dasar, catatan
            ['A. Endokrin & Metabolik', 'Dewasa sehat', 'aktual', 25, 30, 0.8, 1.0, 25, 30, 60, 65, 25, 30, null, null, null, null],
            ['A. Endokrin & Metabolik', 'Gizi kurang', 'aktual', 30, 35, 1.2, 1.5, 30, null, 50, 55, 25, 30, null, null, null, null],
            ['A. Endokrin & Metabolik', 'Malnutrisi sedang-berat', 'aktual', 30, 35, 1.2, 1.5, 30, null, 50, 55, 20, 25, null, null, null, 'Energi(*) & Protein(**) disesuaikan tingkat keparahan.'],
            ['A. Endokrin & Metabolik', 'Obesitas', 'adjusted', 20, 25, 1.2, 1.5, 25, 30, 45, 50, 30, 35, null, null, null, null],
            ['A. Endokrin & Metabolik', 'Prediabetes', 'aktual', 25, 30, 1.0, 1.2, 30, null, 45, 50, 25, 35, null, null, null, null],
            ['A. Endokrin & Metabolik', 'DM tipe 2', 'aktual', 25, 30, 1.0, 1.2, 30, null, 45, 50, 25, 35, null, null, null, null],
            ['A. Endokrin & Metabolik', 'DM + Obesitas', 'adjusted', 20, 25, 1.2, 1.5, 30, null, 40, 45, 30, 35, null, null, null, null],
            ['A. Endokrin & Metabolik', 'DM + CKD', 'aktual', 25, 30, 0.8, null, 30, 35, 45, 50, null, null, null, null, null, 'Serat: individual sesuai kondisi.'],

            ['B. Kardiovaskular', 'Hipertensi', 'aktual', 25, 30, 1.0, 1.2, 25, 30, 55, 60, 30, null, 30, null, 'Rendah Natrium', null],
            ['B. Kardiovaskular', 'Dislipidemia', 'aktual', 25, 30, 1.0, 1.2, 20, 25, 55, 60, 30, 40, 30, null, 'Rendah Lemak Jenuh', null],
            ['B. Kardiovaskular', 'PJK stabil', 'aktual', 25, 30, 1.0, 1.2, 25, 30, 50, 55, 30, null, 30, null, 'Jantung', null],
            ['B. Kardiovaskular', 'Gagal jantung', 'aktual', 25, 30, 1.1, 1.4, 30, null, 50, 55, 25, 30, null, null, 'Rendah Natrium', 'Cairan: individual sesuai kondisi.'],

            ['C. Nefrologi', 'CKD non dialisis', 'aktual', 25, 35, 0.6, 0.8, 30, 35, 50, 55, 20, 30, null, null, 'Renal', 'Cairan: individual sesuai kondisi.'],
            ['C. Nefrologi', 'Hemodialisis', 'aktual', 30, 35, 1.2, null, 30, null, 50, 55, 20, 30, null, null, 'Renal HD', 'Cairan: individual sesuai kondisi.'],
            ['C. Nefrologi', 'CAPD', 'aktual', 30, 35, 1.2, 1.5, 30, 35, 45, 50, 20, 30, null, null, 'Renal CAPD', 'Cairan: individual sesuai kondisi.'],
            ['C. Nefrologi', 'AKI', 'aktual', 25, 30, 1.0, 1.3, 30, null, 50, 55, 20, null, null, null, 'AKI', 'Cairan: individual sesuai kondisi.'],
            ['C. Nefrologi', 'AKI + CRRT', 'aktual', 25, 30, 1.5, 2.0, 30, null, 45, 50, 20, null, null, null, 'CRRT', 'Cairan: individual sesuai kondisi.'],

            ['D. Hepatologi', 'Hepatitis', 'aktual', 30, 35, 1.2, 1.5, 25, 30, 50, 55, null, null, null, null, 'Hati', null],
            ['D. Hepatologi', 'Sirosis kompensata', 'aktual', 30, 35, 1.2, 1.5, 25, 30, 50, 55, null, null, null, null, 'Hati', null],
            ['D. Hepatologi', 'Sirosis dekompensata', 'aktual', 30, 35, 1.2, 1.5, 25, 30, 50, 55, null, null, null, null, 'Hati', null],
            ['D. Hepatologi', 'Ensefalopati hepatik', 'aktual', 30, 35, 1.2, 1.5, 25, 30, 50, 55, null, null, null, null, 'Hati', null],

            ['E. Saluran Cerna', 'GERD', 'aktual', 25, 30, 1.0, 1.2, 20, 25, 55, 60, null, null, null, null, 'GERD', null],
            ['E. Saluran Cerna', 'Gastritis', 'aktual', 25, 30, 1.0, 1.2, 25, 30, 55, 60, null, null, null, null, 'Lambung', null],
            ['E. Saluran Cerna', 'Pankreatitis kronik', 'aktual', 30, 35, 1.2, 1.5, 20, 30, 50, 55, null, null, null, null, 'Pankreas', null],
            ['E. Saluran Cerna', 'IBD', 'aktual', 30, 35, 1.2, 1.5, 30, null, 50, null, null, null, null, null, 'IBD', null],

            ['F. Onkologi', 'Kanker stabil', 'aktual', 25, 30, 1.2, 1.5, 30, 35, 45, 50, null, null, null, null, 'Onkologi', null],
            ['F. Onkologi', 'Cachexia', 'aktual', 30, 35, 1.5, 2.0, 30, 35, 45, 50, null, null, null, null, 'TETP', null],
            ['F. Onkologi', 'Head & Neck Cancer', 'aktual', 30, 35, 1.5, null, 30, null, 50, null, null, null, null, null, 'Onkologi', null],

            ['G. Penyakit Kritis (ICU)', 'ICU umum', 'aktual', 25, null, 1.3, null, 30, null, 50, null, null, null, null, null, 'ICU', null],
            ['G. Penyakit Kritis (ICU)', 'Sepsis', 'aktual', 25, null, 1.3, null, 30, 35, 45, 50, null, null, null, null, 'ICU', null],
            ['G. Penyakit Kritis (ICU)', 'Syok septik', 'aktual', 20, 25, 1.3, null, 30, null, 50, null, null, null, null, null, 'ICU', null],
            ['G. Penyakit Kritis (ICU)', 'Trauma', 'aktual', 25, 30, 1.5, 2.0, 30, null, 45, 50, null, null, null, null, 'Trauma', null],
            ['G. Penyakit Kritis (ICU)', 'Luka bakar >20% TBSA', 'aktual', 30, 35, 1.5, 2.0, 25, 30, 50, 55, null, null, null, null, 'Burn', null],
            ['G. Penyakit Kritis (ICU)', 'Ventilator', 'aktual', 25, null, 1.3, null, 30, 35, 45, 50, null, null, null, null, 'ICU', null],
            ['G. Penyakit Kritis (ICU)', 'ARDS', 'aktual', 25, null, 1.3, null, 30, 35, 45, 50, null, null, null, null, 'ICU', null],

            ['H. Paru', 'PPOK', 'aktual', 30, null, 1.2, 1.5, 35, 40, 40, 45, null, null, null, null, 'Pulmonologi', null],
            ['H. Paru', 'TB paru', 'aktual', 30, 35, 1.2, 1.5, 30, null, 50, 55, null, null, null, null, 'Tinggi Energi Tinggi Protein', null],

            ['I. Obstetri', 'Kehamilan normal', 'aktual', null, null, 1.1, null, 25, 30, 55, 60, null, null, null, null, 'Hamil', 'Energi disesuaikan trimester kehamilan.'],
            ['I. Obstetri', 'Diabetes gestasional', 'aktual', null, null, 1.1, null, 30, 35, 40, 45, null, null, null, null, 'DM Kehamilan', 'Energi: individual sesuai kondisi.'],
            ['I. Obstetri', 'Hiperemesis gravidarum', 'aktual', 30, 35, 1.2, 1.5, 25, 30, 50, 55, null, null, null, null, 'Hiperemesis', null],
            ['I. Obstetri', 'Laktasi', 'aktual', null, null, 1.3, null, 25, 30, 50, 55, null, null, null, null, 'Laktasi', 'Energi: tambahan sesuai tahap laktasi.'],
        ];

        // updateOrCreate (bukan delete()+create()) — supaya ID baris yang
        // sudah dipakai lewat relasi pasien_kategori_diagnosis_gizi TIDAK
        // berubah tiap kali seeder ini dijalankan ulang (mis. lewat migrate
        // di instalasi yang sudah punya data pasien).
        foreach ($rows as $i => $r) {
            KategoriDiagnosisGizi::query()->updateOrCreate([
                'kelompok' => $r[0],
                'nama' => $r[1],
            ], [
                'basis_bb' => $r[2],
                'energi_kkal_per_kgbb_min' => $r[3],
                'energi_kkal_per_kgbb_max' => $r[4],
                'protein_min' => $r[5],
                'protein_max' => $r[6],
                'lemak_persen_min' => $r[7],
                'lemak_persen_max' => $r[8],
                'karbo_persen_min' => $r[9],
                'karbo_persen_max' => $r[10],
                'serat_g_per_hari_min' => $r[11],
                'serat_g_per_hari_max' => $r[12],
                'cairan_ml_per_kgbb_min' => $r[13],
                'cairan_ml_per_kgbb_max' => $r[14],
                'diet_dasar' => $r[15],
                'catatan' => $r[16],
                'urutan' => $i + 1,
                'aktif' => true,
            ]);
        }
    }
}
