<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Menambahkan konten Edukasi untuk topik-topik diet klinis (obesitas,
     * diabetes melitus, tinggi kalori tinggi protein, rendah kolesterol,
     * rendah purin/asam urat, penyakit ginjal kronis, rendah lemak rendah
     * garam, rendah lemak) yang dipakai di menu Perencanaan Makan sebagai
     * poin-poin edukasi yang bisa dicentang dokter untuk lembar cetak.
     * Idempoten — aman dijalankan berkali-kali (updateOrInsert per
     * kombinasi kelompok+teks, tidak menduplikasi baris yang sudah ada).
     */
    public function up(): void
    {
        $urutanAwal = (int) (DB::table('edukasis')->max('urutan') ?? 0);

        $rows = [
            // OBESITAS
            ['Obesitas', 'Obesitas adalah penumpukan lemak tubuh berlebihan yang meningkatkan risiko berbagai penyakit'],
            ['Obesitas', 'Kriteria obesitas Asia Pasifik: IMT ≥ 25 kg/m², lingkar perut pria ≥ 90 cm, wanita ≥ 80 cm'],
            ['Obesitas', 'Obesitas meningkatkan risiko jantung/stroke, diabetes tipe 2, hipertensi, nyeri sendi, sleep apnea, perlemakan hati, dan beberapa jenis kanker'],
            ['Obesitas', 'Gunakan prinsip Isi Piringku: 1/2 piring sayur, 1/4 piring lauk/protein, 1/4 piring makanan pokok'],
            ['Obesitas', 'Minum air putih 8-12 gelas (±2 liter) per hari sesuai kebutuhan dan kondisi'],
            ['Obesitas', 'Buah 1-2 porsi/hari sebagai selingan atau pencuci mulut'],
            ['Obesitas', 'Batasi gula, garam, lemak, dan santan kental; pilih cara masak rebus/kukus/panggang/tumis sedikit minyak'],
            ['Obesitas', 'Pilih karbohidrat lebih baik: nasi merah, oat, kentang rebus, ubi, jagung, singkong, roti gandum utuh'],
            ['Obesitas', 'Pilih sumber protein berkualitas: ikan, ayam tanpa kulit, telur, tahu, tempe, kacang-kacangan, susu rendah lemak'],
            ['Obesitas', 'Pilih lemak sehat: alpukat, kacang-kacangan, minyak zaitun, ikan berlemak (salmon, sarden)'],
            ['Obesitas', 'Batasi minuman manis, makanan tinggi lemak dan gorengan, makanan manis olahan, serta daging olahan tinggi garam (sosis, nugget, kornet)'],
            ['Obesitas', 'Tidak ada makanan yang dilarang total — kuncinya porsi, frekuensi, dan keseimbangan'],
            ['Obesitas', 'Target penurunan berat badan realistis: 0,5-1 kg per minggu, atau 5-10% berat badan awal dalam 6 bulan pertama'],
            ['Obesitas', 'Aktivitas fisik minimal 150-300 menit/minggu intensitas sedang, ditambah latihan kekuatan otot 2-3 kali/minggu'],
            ['Obesitas', 'Tidur cukup 7-9 jam per malam dan kelola stres dengan baik'],
            ['Obesitas', 'Pantau berat badan secara rutin dan kontrol berkala ke dokter/ahli gizi'],

            // DIABETES MELITUS (tambahan — kelompok ini sudah ada sebelumnya)
            ['Diabetes Melitus', 'Diabetes melitus adalah kadar gula darah tinggi karena insulin tidak cukup atau tidak bekerja efektif; bila tak dikendalikan dapat merusak mata, ginjal, saraf, jantung, dan kaki'],
            ['Diabetes Melitus', '5 pilar pengelolaan diabetes: pola makan sehat, aktivitas fisik teratur, pengobatan sesuai anjuran dokter, edukasi berkelanjutan, dan pemantauan gula darah berkala'],
            ['Diabetes Melitus', 'Gunakan prinsip Isi Piringku: 1/4 piring makanan pokok karbohidrat kompleks, 1/4 piring lauk protein rendah lemak, sisanya sayuran non-tepung, dan 1 porsi buah'],
            ['Diabetes Melitus', 'Pilih karbohidrat kompleks (nasi merah, oat, jagung, kentang, ubi, roti gandum) dan batasi porsi nasi berlebihan'],
            ['Diabetes Melitus', 'Batasi gula pasir, sirup, minuman manis/bersoda, kue manis, permen, susu kental manis, dan makanan ultra-proses'],
            ['Diabetes Melitus', 'Kenali tanda hipoglikemia (gemetar, keringat dingin, lapar berlebihan, pusing, jantung berdebar, sulit konsentrasi) — segera konsumsi 15 gram karbohidrat sederhana (3-4 tablet glukosa, 1/2 gelas jus manis, atau 1 sendok madu)'],
            ['Diabetes Melitus', 'Pemantauan rutin: gula darah puasa & 2 jam setelah makan, HbA1c tiap 3 bulan, tekanan darah, profil lipid, fungsi ginjal, pemeriksaan mata dan kaki diabetik'],

            // DIET TINGGI KALORI TINGGI PROTEIN
            ['Diet Tinggi Kalori Tinggi Protein', 'Diperlukan untuk pasien dengan berat badan rendah/menurun, pasca operasi atau penyakit kronis, luka/infeksi/kondisi katabolik, dan pemulihan malnutrisi'],
            ['Diet Tinggi Kalori Tinggi Protein', 'Prinsip: energi 30-35 kkal/kgBB/hari dan protein 1,2-1,5 g/kgBB/hari (atau sesuai kondisi)'],
            ['Diet Tinggi Kalori Tinggi Protein', 'Makan 3 kali makan utama ditambah 2-3 kali selingan, porsi kecil tapi sering dan padat kalori/protein'],
            ['Diet Tinggi Kalori Tinggi Protein', 'Sumber protein tinggi: daging sapi/ayam, ikan (tuna, salmon, kembung, kakap), telur, tahu, tempe, susu full cream, keju'],
            ['Diet Tinggi Kalori Tinggi Protein', 'Sumber karbohidrat tinggi kalori: nasi, roti, pasta, kentang, ubi, oatmeal, havermut'],
            ['Diet Tinggi Kalori Tinggi Protein', 'Sumber lemak sehat: minyak zaitun/kanola, alpukat, kacang-kacangan, biji-bijian, selai kacang, santan, mentega'],
            ['Diet Tinggi Kalori Tinggi Protein', 'Buah tinggi kalori: pisang, alpukat, mangga, pepaya, kurma, kismis, buah kering'],
            ['Diet Tinggi Kalori Tinggi Protein', 'Batasi makanan rendah kalori/protein (sup bening, sayur mentah berlebihan, kerupuk), minuman/makanan penurun nafsu makan (kopi/teh kental berlebihan, soda), gula sederhana berlebih, dan serat kasar berlebihan'],
            ['Diet Tinggi Kalori Tinggi Protein', 'Tips: tambahkan 1-2 sdm minyak/mentega/santan pada makanan, gunakan susu/keju/yoghurt full cream tiap kali makan, makan sedikit tapi sering, hindari minum banyak sebelum/saat makan'],
            ['Diet Tinggi Kalori Tinggi Protein', 'Contoh selingan tinggi kalori tinggi protein: smoothie susu+pisang+selai kacang+oatmeal, puding susu+keju parut, roti isi telur/keju/selai kacang, yoghurt full cream+buah+madu, alpukat+susu kental manis'],

            // DIET RENDAH KOLESTEROL
            ['Diet Rendah Kolesterol', 'Kolesterol LDL yang tinggi dapat menumpuk di pembuluh darah dan meningkatkan risiko jantung koroner serta stroke'],
            ['Diet Rendah Kolesterol', 'Tujuan: menurunkan kolesterol LDL & trigliserida, mencegah penyumbatan pembuluh darah, menjaga berat badan ideal, dan mengontrol tekanan darah'],
            ['Diet Rendah Kolesterol', 'Gunakan prinsip Isi Piringku: 1/2 sayuran, 1/4 lauk rendah lemak (ikan, ayam tanpa kulit, tahu, tempe, putih telur), 1/4 makanan pokok tinggi serat, dan buah 2-3 porsi/hari'],
            ['Diet Rendah Kolesterol', 'Gunakan minyak sehat (zaitun, kanola) dalam jumlah terbatas, maksimal 3-4 sendok makan per hari'],
            ['Diet Rendah Kolesterol', 'Hindari tinggi lemak jenuh (daging berlemak, kulit ayam, mentega, santan kental, keju berlemak) dan lemak trans (margarin padat, kue kering, donat, biskuit, mi instan, keripik)'],
            ['Diet Rendah Kolesterol', 'Hindari gorengan, makanan olahan (sosis, nugget, kornet, ham), dan makanan tinggi kolesterol (jeroan: hati, ginjal, usus, otak; kuning telur berlebihan)'],
            ['Diet Rendah Kolesterol', 'Konsumsi makanan tinggi serat (sayur, buah, oatmeal, kacang-kacangan) dan olahraga minimal 150 menit/minggu'],

            // DIET RENDAH PURIN (ASAM URAT)
            ['Diet Rendah Purin (Asam Urat)', 'Asam urat adalah hasil pemecahan purin; bila kadarnya tinggi (hiperurisemia) dapat menyebabkan nyeri sendi (gout), batu ginjal, dan kerusakan ginjal'],
            ['Diet Rendah Purin (Asam Urat)', 'Gejala yang sering muncul: nyeri sendi mendadak (bengkak, merah, panas), kekakuan sendi, benjolan asam urat (tofi), nyeri pinggang/batu ginjal'],
            ['Diet Rendah Purin (Asam Urat)', 'Minum air putih 2-3 liter/hari (kecuali ada pembatasan cairan dari dokter) untuk membantu mengeluarkan asam urat melalui urine'],
            ['Diet Rendah Purin (Asam Urat)', 'Lauk rendah purin yang dianjurkan: telur, ayam tanpa kulit, ikan secukupnya (2-3 kali/minggu), tahu, tempe, susu/yoghurt rendah lemak'],
            ['Diet Rendah Purin (Asam Urat)', 'Hindari makanan sangat tinggi purin (>150 mg/100g): jeroan (hati, ginjal, usus, limpa, paru, otak), sarden, ikan teri, makarel, kerang, remis, kepiting'],
            ['Diet Rendah Purin (Asam Urat)', 'Batasi daging merah (sapi, kambing, bebek), hindari alkohol terutama bir, dan hindari minuman tinggi fruktosa (bersoda, sirup, kemasan manis, boba)'],
            ['Diet Rendah Purin (Asam Urat)', 'Batasi udang dalam jumlah banyak, daging olahan (sosis, nugget), makanan cepat saji, dan gorengan; hindari ekstrak daging/kaldu pekat'],
            ['Diet Rendah Purin (Asam Urat)', 'Diet rendah purin bukan berarti menghindari semua protein — pilih sumber protein rendah purin, atur porsi makan, dan hindari puasa/diet ekstrem'],

            // PENYAKIT GINJAL KRONIS (PGK)
            ['Penyakit Ginjal Kronis (PGK)', 'PGK adalah penurunan fungsi ginjal secara perlahan yang menetap selama 3 bulan atau lebih, dengan penyebab terbanyak diabetes melitus, hipertensi, dan penyakit ginjal lainnya'],
            ['Penyakit Ginjal Kronis (PGK)', 'Gejala yang sering muncul: mudah lelah, mual/muntah/nafsu makan menurun, bengkak kaki/wajah/tangan, kencing berbusa atau jumlah berubah, gatal-gatal, sesak napas'],
            ['Penyakit Ginjal Kronis (PGK)', 'Tujuan terapi gizi: memperlambat penurunan fungsi ginjal, mencegah kekurangan gizi, menjaga keseimbangan cairan/elektrolit/asam basa, dan meningkatkan kualitas hidup'],
            ['Penyakit Ginjal Kronis (PGK)', 'PGK tanpa hemodialisis: energi 30-35 kkal/kgBB ideal/hari, protein dibatasi 0,6-0,8 g/kgBB ideal/hari (pilih protein bernilai biologis tinggi)'],
            ['Penyakit Ginjal Kronis (PGK)', 'PGK dengan hemodialisis: energi tetap 30-35 kkal/kgBB ideal/hari, tapi protein lebih tinggi 1,2-1,4 g/kgBB ideal/hari karena protein hilang saat dialisis'],
            ['Penyakit Ginjal Kronis (PGK)', 'Batasi natrium 2-3 gram/hari (±1 sendok teh garam), fosfor 800-1000 mg/hari, dan kalium sesuai kadar darah'],
            ['Penyakit Ginjal Kronis (PGK)', 'Batasi cairan = jumlah urine 24 jam + 500 mL/hari (tanpa dialisis) atau + 500-700 mL/hari (dengan dialisis), termasuk air minum, sup, kuah buah, es, susu, teh, kopi'],
            ['Penyakit Ginjal Kronis (PGK)', 'Hindari makanan tinggi kalium (pisang, jeruk, alpukat, melon, tomat, bayam, singkong, cokelat) dan tinggi fosfor (susu kental, keju, kacang-kacangan, jeroan, telur ikan, ikan teri) bila kadarnya tinggi di darah'],
            ['Penyakit Ginjal Kronis (PGK)', 'Tips membatasi kalium pada sayur/buah: kupas kulit, potong kecil-kecil, rendam air hangat 2-3 jam, buang air rendaman, baru dimasak seperti biasa'],
            ['Penyakit Ginjal Kronis (PGK)', 'Cara masak dianjurkan: rebus (buang air rebusan pertama untuk sayur tinggi kalium), kukus, panggang, tumis sedikit minyak — hindari menggoreng'],

            // DIET RENDAH LEMAK RENDAH GARAM
            ['Diet Rendah Lemak Rendah Garam', 'Diperlukan untuk penyakit jantung koroner, hipertensi, gagal jantung, penyakit ginjal, kolesterol tinggi, atau pasca operasi/penyakit kronis'],
            ['Diet Rendah Lemak Rendah Garam', 'Batasi lemak total 20-25% dari total energi/hari dan garam (natrium) kurang dari 2000 mg/hari — setara kurang dari 1 sendok teh garam dapur per hari'],
            ['Diet Rendah Lemak Rendah Garam', '1 sendok teh garam dapur setara dengan 2000 mg natrium — termasuk garam tersembunyi dalam makanan olahan'],
            ['Diet Rendah Lemak Rendah Garam', 'Minum air putih cukup 6-8 gelas/hari untuk membantu mengeluarkan natrium berlebih'],
            ['Diet Rendah Lemak Rendah Garam', 'Hindari makanan tinggi garam/natrium (ikan asin, daging asap, mi instan, makanan kaleng, kerupuk) dan penyedap tinggi natrium (MSG/vetsin, kaldu bubuk, saus instan)'],
            ['Diet Rendah Lemak Rendah Garam', 'Tips membatasi garam: masak sendiri di rumah, jangan tambahkan garam/kecap/saus di meja makan, baca label kemasan, dan gunakan rempah alami (bawang putih, jahe, kunyit, serai, daun salam, jeruk nipis) sebagai pengganti'],
            ['Diet Rendah Lemak Rendah Garam', 'Diet rendah lemak rendah garam bukan hanya mengurangi keluhan, tapi melindungi jantung, pembuluh darah, dan ginjal — perlu dilakukan konsisten'],

            // DIET RENDAH LEMAK
            ['Diet Rendah Lemak', 'Batasi lemak jenuh (lemak hewani, santan kental, keju tinggi lemak) dan lemak trans (margarin keras, gorengan, cepat saji); ganti dengan lemak tak jenuh (minyak zaitun/kanola, alpukat, ikan, kacang-kacangan)'],
            ['Diet Rendah Lemak', 'Batasi total lemak 20-30% dari total energi per hari'],
            ['Diet Rendah Lemak', 'Hindari gorengan (minyak banyak & dipakai berulang), makanan cepat saji, dan makanan manis berlemak tinggi (kue tart, es krim, cokelat, whipped cream)'],
            ['Diet Rendah Lemak', 'Tips: pilih produk "rendah lemak"/low fat dan baca label gizi, pilih daging tanpa lemak dan buang lemak yang tampak, gunakan minyak nabati sehat maksimal 2-3 sendok makan per hari'],
            ['Diet Rendah Lemak', 'Konsumsi ikan minimal 2 kali/minggu dan perbanyak serat dari sayur, buah, serta biji-bijian utuh'],
            ['Diet Rendah Lemak', 'Cara masak dianjurkan: kukus, rebus, panggang, tumis sedikit minyak — batasi menggoreng dan memasak dengan santan kental/mentega berlebihan'],
        ];

        foreach ($rows as $i => [$kelompok, $teks]) {
            DB::table('edukasis')->updateOrInsert(
                ['kelompok' => $kelompok, 'teks' => $teks],
                [
                    'urutan' => $urutanAwal + $i + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        $kelompokBaru = [
            'Diet Tinggi Kalori Tinggi Protein',
            'Diet Rendah Kolesterol',
            'Diet Rendah Purin (Asam Urat)',
            'Penyakit Ginjal Kronis (PGK)',
            'Diet Rendah Lemak Rendah Garam',
            'Diet Rendah Lemak',
        ];

        // Kelompok yang murni baru dari migration ini: hapus semua barisnya.
        DB::table('edukasis')->whereIn('kelompok', $kelompokBaru)->delete();

        // Kelompok "Obesitas" dan "Diabetes Melitus" murni ditambah (bukan
        // dibuat baru) — hapus berdasarkan daftar teks yang persis ditambahkan
        // migration ini, supaya baris yang sudah ada sebelumnya tidak ikut terhapus.
        DB::table('edukasis')->where('kelompok', 'Obesitas')->delete();

        $teksDiabetesBaru = [
            'Diabetes melitus adalah kadar gula darah tinggi karena insulin tidak cukup atau tidak bekerja efektif; bila tak dikendalikan dapat merusak mata, ginjal, saraf, jantung, dan kaki',
            '5 pilar pengelolaan diabetes: pola makan sehat, aktivitas fisik teratur, pengobatan sesuai anjuran dokter, edukasi berkelanjutan, dan pemantauan gula darah berkala',
            'Gunakan prinsip Isi Piringku: 1/4 piring makanan pokok karbohidrat kompleks, 1/4 piring lauk protein rendah lemak, sisanya sayuran non-tepung, dan 1 porsi buah',
            'Pilih karbohidrat kompleks (nasi merah, oat, jagung, kentang, ubi, roti gandum) dan batasi porsi nasi berlebihan',
            'Batasi gula pasir, sirup, minuman manis/bersoda, kue manis, permen, susu kental manis, dan makanan ultra-proses',
            'Kenali tanda hipoglikemia (gemetar, keringat dingin, lapar berlebihan, pusing, jantung berdebar, sulit konsentrasi) — segera konsumsi 15 gram karbohidrat sederhana (3-4 tablet glukosa, 1/2 gelas jus manis, atau 1 sendok madu)',
            'Pemantauan rutin: gula darah puasa & 2 jam setelah makan, HbA1c tiap 3 bulan, tekanan darah, profil lipid, fungsi ginjal, pemeriksaan mata dan kaki diabetik',
        ];
        DB::table('edukasis')->where('kelompok', 'Diabetes Melitus')->whereIn('teks', $teksDiabetesBaru)->delete();
    }
};
