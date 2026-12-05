<?php

namespace Database\Seeders;

use App\Models\Bahan;
use Illuminate\Database\Seeder;

class BahanMakananDbmpSeeder extends Seeder
{
    public function run(): void
    {
        // golongan_id => [ [nama, gram, urt_jumlah, urt_satuan], ... ]
        $data = [
            1 => [ // Karbohidrat
                ['Beras', 50, 0.5, 'gelas'],
                ['Bihun', 50, 0.5, 'gelas'],
                ['Biskuit', 40, 4, 'buah besar'],
                ['Bubur beras', 400, 2, 'gelas'],
                ['Crackers', 50, 5, 'buah sedang'],
                ['Jagung segar', 120, 0.5, 'gelas'],
                ['Kentang', 210, 2, 'buah sedang'],
                ['Makaroni', 50, 0.5, 'gelas'],
                ['Mi basah', 200, 2, 'gelas'],
                ['Mi kering', 50, 1, 'gelas'],
                ['Nasi', 100, 0.75, 'gelas'],
                ['Nasi tim', 200, 1, 'gelas'],
                ['Roti putih', 70, 3, 'iris'],
                ['Singkong', 120, 1.5, 'potong'],
                ['Talas', 125, 0.5, 'buah sedang'],
                ['Tape singkong', 100, 1, 'potong sedang'],
                ['Tepung beras', 50, 8, 'sendok makan'],
                ['Tepung terigu', 50, 5, 'sendok makan'],
                ['Tepung hunkwee', 50, 10, 'sendok makan'],
                ['Ubi', 135, 1, 'buah sedang'],
            ],
            2 => [ // Lauk Hewani Rendah Lemak
                ['Ayam tanpa kulit', 40, 1, 'potong sedang'],
                ['Babat', 40, 1, 'potong sedang'],
                ['Daging kerbau', 35, 1, 'potong sedang'],
                ['Ikan segar', 40, 0.33, 'ekor sedang'],
                ['Ikan asin', 15, 1, 'potong kecil'],
                ['Ikan teri', 15, 1, 'sendok makan'],
                ['Kepiting', 50, 0.33, 'gelas'],
                ['Kerang', 90, 0.5, 'gelas'],
                ['Udang segar', 35, 5, 'ekor sedang'],
                ['Cumi-cumi', 45, 1, 'ekor sedang'],
                ['Putih telur ayam', 65, 1.5, 'butir'],
            ],
            3 => [ // Lauk Hewani Lemak Sedang
                ['Bakso', 170, 10, 'buah sedang'],
                ['Daging kambing', 40, 1, 'potong sedang'],
                ['Daging sapi', 35, 1, 'potong sedang'],
                ['Hati ayam', 30, 1, 'potong sedang'],
                ['Hati sapi', 35, 1, 'potong sedang'],
                ['Otak', 60, 1, 'potong besar'],
                ['Telur ayam', 55, 1, 'butir'],
                ['Telur bebek', 50, 1, 'butir'],
                ['Usus sapi', 50, 1, 'potong besar'],
            ],
            4 => [ // Lauk Hewani Tinggi Lemak
                ['Ayam dengan kulit', 35, 1, 'potong sedang'],
                ['Bebek', 45, 1, 'potong sedang'],
                ['Corned beef', 45, 3, 'sendok makan'],
                ['Daging babi', 50, 1, 'potong sedang'],
                ['Kuning telur ayam', 45, 4, 'butir'],
                ['Sosis', 50, 1, 'potong kecil'],
                ['Ham', 40, 1.5, 'potong kecil'],
                ['Sarden', 35, 0.5, 'potong sedang'],
            ],
            5 => [ // Lauk Nabati
                ['Kacang hijau', 20, 2, 'sendok makan'],
                ['Kacang kedelai', 25, 2.5, 'sendok makan'],
                ['Kacang merah', 20, 2, 'sendok makan'],
                ['Kacang tanah', 15, 2, 'sendok makan'],
                ['Kacang tolo', 20, 2, 'sendok makan'],
                ['Keju kacang tanah', 15, 2, 'sendok makan'],
                ['Oncom', 40, 2, 'potong kecil'],
                ['Tahu', 110, 1, 'buah besar'],
                ['Tempe kedelai', 50, 2, 'potong sedang'],
                ['Pete segar', 55, 0.5, 'gelas'],
            ],
            6 => [ // Sayur (Golongan B & C, 100g = 2 mangkuk sedang)
                ['Bayam', 100, 2, 'mangkuk sedang'],
                ['Bit', 100, 2, 'mangkuk sedang'],
                ['Buncis', 100, 2, 'mangkuk sedang'],
                ['Brokoli', 100, 2, 'mangkuk sedang'],
                ['Caisim', 100, 2, 'mangkuk sedang'],
                ['Daun pakis', 100, 2, 'mangkuk sedang'],
                ['Daun kemangi', 100, 2, 'mangkuk sedang'],
                ['Genjer', 100, 2, 'mangkuk sedang'],
                ['Jagung muda', 100, 2, 'mangkuk sedang'],
                ['Jantung pisang', 100, 2, 'mangkuk sedang'],
                ['Kol', 100, 2, 'mangkuk sedang'],
                ['Kembang kol', 100, 2, 'mangkuk sedang'],
                ['Kapri muda', 100, 2, 'mangkuk sedang'],
                ['Kangkung', 100, 2, 'mangkuk sedang'],
                ['Kucai', 100, 2, 'mangkuk sedang'],
                ['Kacang panjang', 100, 2, 'mangkuk sedang'],
                ['Kecipir', 100, 2, 'mangkuk sedang'],
                ['Labu siam', 100, 2, 'mangkuk sedang'],
                ['Labu waluh', 100, 2, 'mangkuk sedang'],
                ['Pare', 100, 2, 'mangkuk sedang'],
                ['Pepaya muda', 100, 2, 'mangkuk sedang'],
                ['Rebung', 100, 2, 'mangkuk sedang'],
                ['Toge kacang hijau', 100, 2, 'mangkuk sedang'],
                ['Terong', 100, 2, 'mangkuk sedang'],
                ['Wortel', 100, 2, 'mangkuk sedang'],
                ['Bayam merah', 100, 2, 'mangkuk sedang'],
                ['Daun katuk', 100, 2, 'mangkuk sedang'],
                ['Daun melinjo', 100, 2, 'mangkuk sedang'],
                ['Daun pepaya', 100, 2, 'mangkuk sedang'],
                ['Daun singkong', 100, 2, 'mangkuk sedang'],
                ['Kacang kapri', 100, 2, 'mangkuk sedang'],
                ['Kluwih', 100, 2, 'mangkuk sedang'],
                ['Melinjo', 100, 2, 'mangkuk sedang'],
                ['Nangka muda', 100, 2, 'mangkuk sedang'],
                ['Toge kacang kedelai', 100, 2, 'mangkuk sedang'],
            ],
            7 => [ // Buah
                ['Anggur', 165, 20, 'buah sedang'],
                ['Apel merah', 85, 1, 'buah kecil'],
                ['Belimbing', 140, 1, 'buah besar'],
                ['Blewah', 70, 1, 'potong sedang'],
                ['Duku', 80, 9, 'buah sedang'],
                ['Durian', 35, 2, 'buah besar'],
                ['Jeruk manis', 110, 2, 'buah sedang'],
                ['Jambu air', 110, 2, 'buah besar'],
                ['Jambu biji', 100, 1, 'buah besar'],
                ['Kolang kaling', 25, 5, 'buah sedang'],
                ['Kedongdong', 120, 2, 'buah sedang'],
                ['Leci', 15, 10, 'buah'],
                ['Mangga', 90, 0.75, 'buah besar'],
                ['Melon', 190, 1, 'potong besar'],
                ['Pear', 85, 0.5, 'buah sedang'],
                ['Nanas', 95, 0.25, 'buah sedang'],
                ['Nangka masak', 45, 3, 'buah sedang'],
                ['Pisang ambon', 50, 1, 'buah'],
                ['Pepaya', 110, 1, 'potong besar'],
                ['Rambutan', 75, 8, 'buah'],
                ['Sawo', 55, 1, 'buah sedang'],
                ['Semangka', 180, 2, 'potong sedang'],
                ['Sirsak', 60, 0.5, 'buah sedang'],
                ['Salak', 65, 2, 'buah sedang'],
            ],
            13 => [ // Gula
                ['Gula', 13, 1, 'sendok makan'],
                ['Madu', 15, 1, 'sendok makan'],
            ],
            8 => [ // Susu Tanpa Lemak
                ['Susu skim cair', 200, 1, 'gelas'],
                ['Tepung susu skim', 20, 4, 'sendok makan'],
                ['Yoghurt non fat', 120, 0.67, 'gelas'],
            ],
            9 => [ // Susu Rendah Lemak (PDF) / Lemak Sedang (sistem kita)
                ['Keju', 35, 1, 'potong kecil'],
                ['Susu kambing', 165, 0.75, 'gelas'],
                ['Susu sapi', 200, 1, 'gelas'],
                ['Susu kental manis', 100, 0.5, 'gelas'],
                ['Yoghurt susu penuh', 200, 1, 'gelas'],
            ],
            10 => [ // Susu Tinggi Lemak
                ['Susu kerbau', 100, 0.5, 'gelas'],
                ['Tepung susu penuh', 30, 6, 'sendok makan'],
            ],
            11 => [ // Minyak dan Lemak (Tidak Jenuh + Jenuh)
                ['Alpukat (minyak)', 60, 0.5, 'buah besar'],
                ['Kacang almond', 10, 7, 'buah'],
                ['Minyak jagung', 5, 1, 'sendok teh'],
                ['Minyak kedelai', 5, 1, 'sendok teh'],
                ['Minyak zaitun', 5, 1, 'sendok teh'],
                ['Mayones', 20, null, null],
                ['Margarin jagung', 5, null, null],
                ['Kelapa', 15, 1, 'potong kecil'],
                ['Lemak babi/sapi', 5, 1, 'potong kecil'],
                ['Mentega', 5, 1, 'sendok teh'],
                ['Minyak kelapa', 5, 1, 'sendok teh'],
                ['Minyak kelapa sawit', 5, 1, 'sendok teh'],
                ['Santan', 40, 0.33, 'gelas'],
                ['Keju krim', 15, 1, 'potong kecil'],
            ],
            12 => [ // Tanpa Kalori
                ['Agar-agar', null, null, null],
                ['Air kaldu', null, null, null],
                ['Air mineral', null, null, null],
                ['Cuka', null, null, null],
                ['Gula alternatif aspartam', null, null, null],
                ['Gelatin', null, null, null],
                ['Kecap', null, null, null],
                ['Kopi', null, null, null],
                ['Teh', null, null, null],
                ['Gula alternatif sakarin', null, null, null],
            ],
        ];

        $ditambah = 0;
        $dilewati = 0;

        foreach ($data as $golonganIdSnapshot => $items) {
            // Kunci di atas = ID versi database pengembang — lihat IdSnapshot.
            $golonganId = IdSnapshot::golongan($golonganIdSnapshot);
            if ($golonganId === null) {
                continue;
            }

            foreach ($items as [$nama, $gram, $urtJumlah, $urtSatuan]) {
                $sudahAda = Bahan::query()
                    ->where('golongan_id', $golonganId)
                    ->whereRaw('LOWER(nama) = ?', [mb_strtolower($nama)])
                    ->exists();

                if ($sudahAda) {
                    $dilewati++;
                    continue;
                }

                Bahan::create([
                    'golongan_id' => $golonganId,
                    'nama' => $nama,
                    'gram' => $gram,
                    'urt_jumlah' => $urtJumlah,
                    'urt_satuan' => $urtSatuan,
                    'urutan' => 0,
                    'aktif' => true,
                ]);
                $ditambah++;
            }
        }

        $this->command?->info("Bahan Makanan DBMP: {$ditambah} ditambahkan, {$dilewati} dilewati (sudah ada).");
    }
}
