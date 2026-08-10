<?php

namespace Database\Seeders;

use App\Models\Bahan;
use App\Models\Edukasi;
use App\Models\Golongan;
use App\Models\IdeMasakan;
use App\Models\LokasiPraktik;
use App\Models\Pengaturan;
use App\Models\Role;
use App\Models\StandarKalori;
use App\Models\User;
use App\Models\WaktuMakan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUser();
        $golongan = $this->seedGolongan();
        $waktu = $this->seedWaktuMakan();
        $this->seedBahan($golongan, $waktu);
        $this->seedStandarKalori();
        $this->seedEdukasi();
        $this->seedIdeMasakan($waktu);
        $this->seedLokasiPraktik();
        $this->seedPengaturan();

        // Data acuan klinis (diagnosis, modifikasi diet, daftar bahan penukar
        // resmi) — dipisah jadi seeder sendiri karena datanya besar, tapi tetap
        // ikut jalan otomatis di sini supaya instalasi baru langsung lengkap.
        $this->call([
            KategoriDiagnosisGiziSeeder::class,
            ModifikasiDietSeeder::class,
            FaktorStresSeeder::class,
            BahanMakananDbmpSeeder::class,
            BmiKategoriSeeder::class,
            TemplatePorsiSeeder::class,
            RevisiMakananUmumAgustus2026Seeder::class,
        ]);
    }

    protected function seedUser(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@nutrimenu.test'],
            [
                'name' => 'Admin NutriWIF',
                'username' => 'admin',
                'password' => Hash::make('nutrimenu123'),
                'role_id' => Role::where('nama', 'Admin')->value('id'),
                'aktif' => true,
            ]
        );
    }

    protected function seedGolongan(): array
    {
        $rows = [
            ['nama' => 'Gol I — Karbohidrat', 'sub' => null, 'label_output' => 'Makanan pokok', 'energi' => 175, 'protein' => 4, 'lemak' => 0, 'karbo' => 40],
            ['nama' => 'Gol II — Lauk Hewani', 'sub' => 'Rendah Lemak', 'label_output' => 'Lauk hewani', 'energi' => 50, 'protein' => 7, 'lemak' => 2, 'karbo' => 0],
            ['nama' => 'Gol II — Lauk Hewani', 'sub' => 'Lemak Sedang', 'label_output' => 'Lauk hewani', 'energi' => 75, 'protein' => 7, 'lemak' => 5, 'karbo' => 0],
            ['nama' => 'Gol II — Lauk Hewani', 'sub' => 'Tinggi Lemak', 'label_output' => 'Lauk hewani', 'energi' => 150, 'protein' => 7, 'lemak' => 13, 'karbo' => 0],
            ['nama' => 'Gol III — Lauk Nabati', 'sub' => null, 'label_output' => 'Lauk nabati', 'energi' => 75, 'protein' => 5, 'lemak' => 3, 'karbo' => 7],
            ['nama' => 'Gol IV — Sayur (B)', 'sub' => null, 'label_output' => 'Sayur', 'energi' => 25, 'protein' => 1, 'lemak' => 0, 'karbo' => 5],
            ['nama' => 'Gol V — Buah', 'sub' => null, 'label_output' => 'Buah', 'energi' => 25, 'protein' => 1, 'lemak' => 0, 'karbo' => 5],
            ['nama' => 'Gol V — Gula', 'sub' => null, 'label_output' => 'Gula', 'energi' => 25, 'protein' => 1, 'lemak' => 0, 'karbo' => 5],
            ['nama' => 'Gol VI — Susu', 'sub' => 'Rendah Lemak', 'label_output' => 'Susu', 'energi' => 75, 'protein' => 7, 'lemak' => 0, 'karbo' => 10],
            ['nama' => 'Gol VI — Susu', 'sub' => 'Lemak Sedang', 'label_output' => 'Susu', 'energi' => 125, 'protein' => 7, 'lemak' => 6, 'karbo' => 10],
            ['nama' => 'Gol VI — Susu', 'sub' => 'Tinggi Lemak', 'label_output' => 'Susu', 'energi' => 150, 'protein' => 7, 'lemak' => 10, 'karbo' => 10],
            ['nama' => 'Gol VII — Minyak/Lemak', 'sub' => null, 'label_output' => 'Minyak', 'energi' => 50, 'protein' => 0, 'lemak' => 5, 'karbo' => 0],
            ['nama' => 'Gol VIII — Tanpa Kalori', 'sub' => null, 'label_output' => 'Lainnya', 'energi' => 0, 'protein' => 0, 'lemak' => 0, 'karbo' => 0],
        ];

        $keys = ['I', 'IIa', 'IIb', 'IIc', 'III', 'IV', 'Va', 'Vb', 'VIa', 'VIb', 'VIc', 'VII', 'VIII'];
        $models = [];

        foreach ($rows as $i => $row) {
            $row['urutan'] = $i + 1;
            $row['aktif'] = true;
            $models[$keys[$i]] = Golongan::query()->updateOrCreate(
                ['nama' => $row['nama'], 'sub' => $row['sub']],
                $row
            );
        }

        return $models;
    }

    protected function seedWaktuMakan(): array
    {
        // 7 slot — slot dasar dari worksheet awal dokter (kolom 'pagi' sudah
        // diganti nama jadi "Makan Pagi" di praktik sehari-hari), ditambah
        // "Sarapan" dan "Selingan Malam" yang belakangan dipakai lagi.
        $rows = [
            'pagi' => ['nama' => 'Makan Pagi', 'jam' => '07.00 - 08.00', 'tipe' => 'utama', 'persen_default' => 20],
            'sel_pagi' => ['nama' => 'Selingan Pagi', 'jam' => '09.00 - 10.00', 'tipe' => 'selingan', 'persen_default' => 15],
            'siang' => ['nama' => 'Makan Siang', 'jam' => '12.00 - 13.00', 'tipe' => 'utama', 'persen_default' => 25],
            'sel_sore' => ['nama' => 'Selingan Sore', 'jam' => '15.00 - 16.00', 'tipe' => 'selingan', 'persen_default' => 15],
            'malam' => ['nama' => 'Makan Malam', 'jam' => '18.00 - 19.00', 'tipe' => 'utama', 'persen_default' => 25],
            'sarapan' => ['nama' => 'Sarapan', 'jam' => '07.00 - 08.00', 'tipe' => 'utama', 'persen_default' => 20],
            'sel_malam' => ['nama' => 'Selingan Malam', 'jam' => '21.00', 'tipe' => 'selingan', 'persen_default' => 10],
        ];

        $models = [];
        $i = 0;
        foreach ($rows as $key => $row) {
            $i++;
            $models[$key] = WaktuMakan::query()->updateOrCreate(
                ['nama' => $row['nama']],
                array_merge($row, ['urutan' => $i, 'aktif' => true])
            );
        }

        return $models;
    }

    protected function seedBahan(array $g, array $w): void
    {
        $selingan = [$w['sel_pagi']->id, $w['sel_sore']->id];

        $data = [
            // Gol I
            ['golongan' => 'I', 'nama' => 'Nasi putih', 'gram' => 100, 'urt_jumlah' => 6, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null],
            ['golongan' => 'I', 'nama' => 'Bihun', 'gram' => 50, 'urt_jumlah' => 0.5, 'urt_satuan' => 'gelas', 'waktu_ids' => null],
            ['golongan' => 'I', 'nama' => 'Mie', 'gram' => 50, 'urt_jumlah' => 0.5, 'urt_satuan' => 'gelas', 'waktu_ids' => null],
            ['golongan' => 'I', 'nama' => 'Kentang', 'gram' => 210, 'urt_jumlah' => 2, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null],
            ['golongan' => 'I', 'nama' => 'Ubi', 'gram' => 135, 'urt_jumlah' => 1, 'urt_satuan' => 'biji sedang', 'waktu_ids' => null],
            ['golongan' => 'I', 'nama' => 'Roti gandum', 'gram' => 70, 'urt_jumlah' => 2, 'urt_satuan' => 'iris', 'waktu_ids' => $selingan],
            ['golongan' => 'I', 'nama' => 'Biskuit', 'gram' => 40, 'urt_jumlah' => 2, 'urt_satuan' => 'buah besar', 'waktu_ids' => $selingan],
            ['golongan' => 'I', 'nama' => 'Oatmeal', 'gram' => 45, 'urt_jumlah' => 2, 'urt_satuan' => 'sendok makan', 'waktu_ids' => $selingan],

            // Gol II Rendah Lemak
            ['golongan' => 'IIa', 'nama' => 'Daging ayam tanpa kulit', 'gram' => 40, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => null],
            ['golongan' => 'IIa', 'nama' => 'Udang segar', 'gram' => 35, 'urt_jumlah' => 5, 'urt_satuan' => 'ekor sedang', 'waktu_ids' => null],
            ['golongan' => 'IIa', 'nama' => 'Ikan segar', 'gram' => 40, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => null],
            ['golongan' => 'IIa', 'nama' => 'Teri nasi', 'gram' => 20, 'urt_jumlah' => 0.33, 'urt_satuan' => 'gelas', 'waktu_ids' => null],

            // Gol II Lemak Sedang
            ['golongan' => 'IIb', 'nama' => 'Hati ayam', 'gram' => 30, 'urt_jumlah' => 1, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null],
            ['golongan' => 'IIb', 'nama' => 'Hati sapi', 'gram' => 35, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => null],
            ['golongan' => 'IIb', 'nama' => 'Daging sapi', 'gram' => 35, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => null],
            ['golongan' => 'IIb', 'nama' => 'Telur ayam', 'gram' => 55, 'urt_jumlah' => 1, 'urt_satuan' => 'butir', 'waktu_ids' => null],

            // Gol III
            ['golongan' => 'III', 'nama' => 'Tempe', 'gram' => 50, 'urt_jumlah' => 2, 'urt_satuan' => 'potong sedang', 'waktu_ids' => null],
            ['golongan' => 'III', 'nama' => 'Tahu', 'gram' => 110, 'urt_jumlah' => 1, 'urt_satuan' => 'biji besar', 'waktu_ids' => null],
            ['golongan' => 'III', 'nama' => 'Kacang hijau', 'gram' => 20, 'urt_jumlah' => 2, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null],
            ['golongan' => 'III', 'nama' => 'Kacang merah', 'gram' => 20, 'urt_jumlah' => 2, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null],
            ['golongan' => 'III', 'nama' => 'Kembang tahu', 'gram' => 20, 'urt_jumlah' => 1, 'urt_satuan' => 'lembar', 'waktu_ids' => null],
            ['golongan' => 'III', 'nama' => 'Kacang mete', 'gram' => 15, 'urt_jumlah' => 1.5, 'urt_satuan' => 'sendok makan', 'waktu_ids' => $selingan],
            ['golongan' => 'III', 'nama' => 'Kacang almond', 'gram' => 15, 'urt_jumlah' => 7, 'urt_satuan' => 'biji', 'waktu_ids' => $selingan],

            // Gol IV
            ['golongan' => 'IV', 'nama' => 'Daun kelor', 'gram' => 100, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => null],
            ['golongan' => 'IV', 'nama' => 'Daun katuk', 'gram' => 100, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => null],
            ['golongan' => 'IV', 'nama' => 'Pokcoy', 'gram' => 100, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => null],
            ['golongan' => 'IV', 'nama' => 'Bayam', 'gram' => 100, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => null],
            ['golongan' => 'IV', 'nama' => 'Sawi', 'gram' => 100, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => null],
            ['golongan' => 'IV', 'nama' => 'Kol', 'gram' => 100, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => null],
            ['golongan' => 'IV', 'nama' => 'Kangkung', 'gram' => 100, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => null],

            // Gol V — Buah
            ['golongan' => 'Va', 'nama' => 'Jeruk manis', 'gram' => 110, 'urt_jumlah' => 1, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null],
            ['golongan' => 'Va', 'nama' => 'Jambu biji', 'gram' => 100, 'urt_jumlah' => 0.5, 'urt_satuan' => 'buah besar', 'waktu_ids' => null],
            ['golongan' => 'Va', 'nama' => 'Semangka', 'gram' => 180, 'urt_jumlah' => 1, 'urt_satuan' => 'potong sedang', 'waktu_ids' => null],
            ['golongan' => 'Va', 'nama' => 'Strawberry', 'gram' => 215, 'urt_jumlah' => 2, 'urt_satuan' => 'buah besar', 'waktu_ids' => null],
            ['golongan' => 'Va', 'nama' => 'Apel', 'gram' => 85, 'urt_jumlah' => 0.5, 'urt_satuan' => 'buah sedang', 'waktu_ids' => null],

            // Gol V — Gula
            ['golongan' => 'Vb', 'nama' => 'Madu', 'gram' => 15, 'urt_jumlah' => 0.5, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null],
            ['golongan' => 'Vb', 'nama' => 'Gula pasir', 'gram' => 13, 'urt_jumlah' => 1, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null],
            ['golongan' => 'Vb', 'nama' => 'Selai', 'gram' => 15, 'urt_jumlah' => 0.5, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null],

            // Gol VI
            ['golongan' => 'VIb', 'nama' => 'Susu sapi', 'gram' => 200, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => null],
            ['golongan' => 'VIa', 'nama' => 'Susu skim', 'gram' => 200, 'urt_jumlah' => 1, 'urt_satuan' => 'gelas', 'waktu_ids' => null],

            // Gol VII
            ['golongan' => 'VII', 'nama' => 'Minyak goreng', 'gram' => 5, 'urt_jumlah' => 1, 'urt_satuan' => 'sendok teh', 'waktu_ids' => null],
            ['golongan' => 'VII', 'nama' => 'Mentega', 'gram' => 15, 'urt_jumlah' => 1, 'urt_satuan' => 'sendok makan', 'waktu_ids' => null],
            ['golongan' => 'VII', 'nama' => 'Santan', 'gram' => 40, 'urt_jumlah' => 0.33, 'urt_satuan' => 'gelas', 'waktu_ids' => null],
            ['golongan' => 'VII', 'nama' => 'Alpukat', 'gram' => 60, 'urt_jumlah' => 0.5, 'urt_satuan' => 'buah besar', 'waktu_ids' => null],
        ];

        foreach ($data as $i => $row) {
            Bahan::query()->updateOrCreate(
                ['golongan_id' => $g[$row['golongan']]->id, 'nama' => $row['nama']],
                [
                    'gram' => $row['gram'],
                    'urt_jumlah' => $row['urt_jumlah'],
                    'urt_satuan' => $row['urt_satuan'],
                    'waktu_ids' => $row['waktu_ids'],
                    'urutan' => $i + 1,
                    'aktif' => true,
                ]
            );
        }
    }

    protected function seedStandarKalori(): void
    {
        $rows = [
            ['nama' => 'AKG 2019 — Perempuan 19-29 th', 'kalori' => 2250, 'protein' => 60, 'lemak' => 65, 'karbo' => 360],
            ['nama' => 'AKG 2019 — Laki-laki 19-29 th', 'kalori' => 2650, 'protein' => 65, 'lemak' => 75, 'karbo' => 430],
            ['nama' => 'Paket RS 1200 kkal', 'kalori' => 1200, 'protein' => 55, 'lemak' => 40, 'karbo' => 165],
            ['nama' => 'Paket RS 1500 kkal', 'kalori' => 1500, 'protein' => 77, 'lemak' => 50, 'karbo' => 185.5],
            ['nama' => 'Paket RS 1700 kkal', 'kalori' => 1700, 'protein' => 80, 'lemak' => 55, 'karbo' => 215],
            ['nama' => 'Paket RS 1900 kkal', 'kalori' => 1900, 'protein' => 85, 'lemak' => 60, 'karbo' => 250],
        ];

        foreach ($rows as $i => $row) {
            StandarKalori::query()->updateOrCreate(
                ['nama' => $row['nama']],
                array_merge($row, ['urutan' => $i + 1, 'aktif' => true])
            );
        }
    }

    protected function seedEdukasi(): void
    {
        $rows = [
            ['kelompok' => 'Umum', 'teks' => 'Batasi cara memasak dengan menggoreng — utamakan ditumis, direbus, dikukus, dipepes, atau dipanggang'],
            ['kelompok' => 'Umum', 'teks' => 'Batasi konsumsi makanan dan minuman manis dan kemasan'],
            ['kelompok' => 'Umum', 'teks' => 'Olahraga ringan 30 menit, 3-5 kali per minggu'],
            ['kelompok' => 'Ibu Menyusui', 'teks' => 'Minum air putih sedikit-sedikit tapi sering, terutama sebelum dan setelah menyusui'],
            ['kelompok' => 'Ibu Menyusui', 'teks' => 'Konsumsi sumber protein setiap kali makan'],
            ['kelompok' => 'Diabetes Melitus', 'teks' => 'Pilih makanan dengan indeks glikemik rendah'],
            ['kelompok' => 'Diabetes Melitus', 'teks' => 'Makan teratur, jangan melewatkan waktu makan'],
            ['kelompok' => 'Hipertensi', 'teks' => 'Batasi garam maksimal 1 sendok teh per hari'],
            ['kelompok' => 'Hipertensi', 'teks' => 'Hindari makanan yang diawetkan/asin'],
        ];

        foreach ($rows as $i => $row) {
            Edukasi::query()->updateOrCreate(
                ['kelompok' => $row['kelompok'], 'teks' => $row['teks']],
                array_merge($row, ['urutan' => $i + 1, 'aktif' => true])
            );
        }
    }

    protected function seedIdeMasakan(array $w): void
    {
        $rows = [
            ['waktu' => 'pagi', 'teks' => 'Nasi + Pepes ikan kembung + Tumis hati ayam + Sayur daun kelor + Jeruk'],
            ['waktu' => 'sel_pagi', 'teks' => 'Bubur oatmeal + Alpukat'],
            ['waktu' => 'siang', 'teks' => 'Bihun ayam sawi + Empal daging + Apel'],
            ['waktu' => 'sel_sore', 'teks' => 'Es kacang hijau'],
            ['waktu' => 'malam', 'teks' => 'Nasi + Tumis teri nasi + Telur orak-arik + Sayur daun katuk + Semangka'],
        ];

        foreach ($rows as $i => $row) {
            IdeMasakan::query()->updateOrCreate(
                ['waktu_makan_id' => $w[$row['waktu']]->id, 'teks' => $row['teks']],
                ['waktu_makan_id' => $w[$row['waktu']]->id, 'teks' => $row['teks'], 'urutan' => $i + 1, 'aktif' => true]
            );
        }
    }

    protected function seedLokasiPraktik(): void
    {
        $rows = [
            ['nama' => 'RSUA', 'alamat' => 'Jl. Dharmahusada Indah, Mulyorejo, Surabaya', 'jadwal' => 'Senin-Jumat 08.00-10.00'],
            ['nama' => 'Waron Hospital', 'alamat' => 'Jl. Kaliwaron No.106, RT.003/RW.02, Mojo, Kec. Gubeng, Surabaya, Jawa Timur 60285', 'jadwal' => 'Senin & Selasa'],
            ['nama' => 'Praktik Mandiri', 'alamat' => 'Jl. Dukuh Setro ..., Surabaya', 'jadwal' => 'Senin-Jumat 18.00-20.30'],
        ];

        foreach ($rows as $i => $row) {
            LokasiPraktik::query()->updateOrCreate(
                ['nama' => $row['nama']],
                array_merge($row, ['urutan' => $i + 1, 'aktif' => true])
            );
        }
    }

    protected function seedPengaturan(): void
    {
        Pengaturan::set('nama_dokter', 'dr. Widati F, M.Kes, Sp.GK');
        Pengaturan::set('gelar_sub', 'Spesialis Gizi Klinik');
        Pengaturan::set('cairan_default', '1,5-2 liter/hari');
    }
}
