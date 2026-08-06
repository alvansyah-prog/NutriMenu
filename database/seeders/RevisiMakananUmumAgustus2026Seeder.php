<?php

namespace Database\Seeders;

use App\Models\Bahan;
use App\Models\BahanMakananUmum;
use App\Models\Golongan;
use App\Models\Perencanaan;
use App\Models\WaktuMakan;
use Illuminate\Database\Seeder;

/**
 * Revisi 6 Agustus 2026 — bagian "Makanan Umum" dari PDF dokter (Gol I-V).
 * Idempotent — aman dijalankan berkali-kali lewat migrate.
 */
class RevisiMakananUmumAgustus2026Seeder extends Seeder
{
    /**
     * Golongan id Lauk Hewani "Lemak Sedang" ke-edit manual lewat Master Data
     * 1 Agustus 2026 — nama-nya kecampur nama bahan ("... (AYAM PAHA DENGAN
     * KULIT)"). Energi (80 kkal/porsi, bukan 75 seperti seeder awal) SENGAJA
     * dibiarkan — kemungkinan sudah dipakai di Perencanaan pasien yang sudah
     * ada, mengubahnya bisa mengubah kalkulasi rencana lama.
     */
    protected function fixGolonganLemakSedang(): void
    {
        Golongan::query()
            ->where('sub', 'Lemak Sedang')
            ->where('nama', 'like', 'Gol II%')
            ->update(['nama' => 'Gol II — Lauk Hewani']);
    }

    /**
     * Bahan "Daging Ayam" (gram=20, tanpa urt_satuan) — nyangkut dari sesi
     * edit manual yang sama, datanya tidak lengkap. Hapus HANYA kalau belum
     * dipakai di bahan_pilihan Perencanaan manapun (aman untuk data pasien).
     */
    protected function hapusBahanRusak(): void
    {
        $bahan = Bahan::query()
            ->where('nama', 'Daging Ayam')
            ->where('gram', 20)
            ->whereNull('urt_satuan')
            ->first();

        if (! $bahan) {
            return;
        }

        $dipakai = Perencanaan::query()->get(['id', 'bahan_pilihan'])->contains(function ($p) use ($bahan) {
            foreach ((array) $p->bahan_pilihan as $slot) {
                foreach ((array) $slot as $ids) {
                    if (in_array($bahan->id, (array) $ids)) {
                        return true;
                    }
                }
            }

            return false;
        });

        if (! $dipakai) {
            $bahan->delete();
        }
    }

    /**
     * PDF dokter menempatkan "ikan sarden" & "daging ayam dengan kulit" di
     * kelompok Lemak Sedang (75 kkal/porsi) — saat ini masih di Tinggi Lemak.
     */
    protected function pindahkanKeLemakSedang(): void
    {
        $golLemakSedang = Golongan::where('sub', 'Lemak Sedang')->where('nama', 'like', 'Gol II%')->value('id');
        $golTinggiLemak = Golongan::where('sub', 'Tinggi Lemak')->where('nama', 'like', 'Gol II%')->value('id');

        if (! $golLemakSedang || ! $golTinggiLemak) {
            return;
        }

        Bahan::query()
            ->where('golongan_id', $golTinggiLemak)
            ->whereIn('nama', ['Ayam dengan kulit', 'Sarden'])
            ->update(['golongan_id' => $golLemakSedang]);
    }

    /**
     * Bahan yang disebut PDF dokter tapi belum ada di database sama sekali
     * (baru ada "Ikan segar" generik, belum per-spesies). Gram/URT dipakai
     * sama dengan "Ikan segar" yang sudah ada sebagai acuan porsi 50 kkal.
     */
    protected function tambahBahanRevisi(): void
    {
        $golKarbo = Golongan::where('nama', 'like', 'Gol I%')->value('id');
        $golRendahLemak = Golongan::where('sub', 'Rendah Lemak')->where('nama', 'like', 'Gol II%')->value('id');
        $golLemakSedang = Golongan::where('sub', 'Lemak Sedang')->where('nama', 'like', 'Gol II%')->value('id');
        $golTinggiLemak = Golongan::where('sub', 'Tinggi Lemak')->where('nama', 'like', 'Gol II%')->value('id');

        if (! $golKarbo || ! $golRendahLemak || ! $golLemakSedang || ! $golTinggiLemak) {
            return;
        }

        $utama = [1, 3, 5]; // Makan Pagi, Makan Siang, Makan Malam — mengikuti konvensi bahan lauk hewani/karbo lain

        $rows = [
            // golongan_id, nama, gram, urt_jumlah, urt_satuan
            [$golKarbo, 'Nasi merah', 100, 0.75, 'gelas'],
            [$golKarbo, 'Nasi jagung', 100, 1, 'centong'],

            [$golRendahLemak, 'Ikan gabus', 40, 1, 'potong sedang'],
            [$golRendahLemak, 'Ikan kakap', 40, 1, 'potong sedang'],
            [$golRendahLemak, 'Ikan kembung', 40, 1, 'potong sedang'],
            [$golRendahLemak, 'Ikan lele', 40, 1, 'ekor sedang'],
            [$golRendahLemak, 'Ikan mujair', 40, 1, 'ekor sedang'],
            [$golRendahLemak, 'Ikan bandeng', 40, 1, 'potong sedang'],
            [$golRendahLemak, 'Ikan tongkol', 40, 1, 'potong sedang'],
            [$golRendahLemak, 'Ikan tuna', 40, 1, 'potong sedang'],
            [$golRendahLemak, 'Ikan tenggiri', 40, 1, 'potong sedang'],
            [$golRendahLemak, 'Daging sapi (bagian rendah lemak)', 35, 1, 'potong sedang'],

            [$golLemakSedang, 'Ikan mas', 45, 1, 'ekor sedang'],

            [$golTinggiLemak, 'Daging sapi berlemak', 35, 1, 'potong sedang'],
            [$golTinggiLemak, 'Daging kambing berlemak', 40, 1, 'potong sedang'],
            [$golTinggiLemak, 'Salami', 35, 3, 'lembar'],
            [$golTinggiLemak, 'Bacon', 30, 3, 'lembar'],
            [$golTinggiLemak, 'Iga sapi berlemak', 40, 1, 'potong sedang'],
        ];

        foreach ($rows as $i => [$golId, $nama, $gram, $urtJumlah, $urtSatuan]) {
            Bahan::query()->updateOrCreate(
                ['golongan_id' => $golId, 'nama' => $nama],
                [
                    'gram' => $gram,
                    'urt_jumlah' => $urtJumlah,
                    'urt_satuan' => $urtSatuan,
                    'waktu_ids' => $utama,
                    'urutan' => 900 + $i,
                    'aktif' => true,
                ]
            );
        }
    }

    /**
     * Daftar "Makanan Umum" — persis daftar singkat per golongan di halaman 1
     * PDF revisi 6 Agustus 2026 ("REVISI DI MAKANAN UMUM"). SENGAJA cuma
     * daftar pendek populer, BUKAN semua bahan aktif — supaya auto-centang
     * di Perencanaan tidak membanjiri satu golongan dengan puluhan pilihan
     * sekaligus (percobaan pertama pakai semua 200 bahan aktif kebanyakan &
     * kelihatan aneh; sempat dipersempit ke 7 bahan tapi dikembalikan lagi
     * ke daftar PDF ini — lihat riwayat percakapan).
     *
     * Ini HANYA mempengaruhi mana yang otomatis tercentang saat Perencanaan
     * baru dibuat — checklist di halaman detail rencana tetap menampilkan
     * SEMUA bahan aktif (termasuk yang dari DBMP), tidak dibatasi daftar ini.
     */
    protected function daftarMakananUmum(): array
    {
        return [
            // Gol I — Karbohidrat
            'Nasi putih', 'Nasi merah', 'Oatmeal', 'Roti putih', 'Roti gandum', 'Kentang', 'Singkong', 'Ubi', 'Nasi jagung',
            // Gol II — Rendah Lemak
            'Ikan gabus', 'Ikan kakap', 'Ikan kembung', 'Ikan lele', 'Ikan mujair', 'Ikan bandeng', 'Ikan tongkol', 'Ikan tuna', 'Ikan tenggiri',
            'Udang segar', 'Kerang', 'Cumi-cumi', 'Putih telur ayam', 'Daging ayam tanpa kulit', 'Daging sapi (bagian rendah lemak)',
            // Gol II — Lemak Sedang
            'Daging sapi', 'Daging kambing', 'Ayam dengan kulit', 'Telur ayam', 'Telur bebek', 'Sarden', 'Ikan mas', 'Hati ayam', 'Hati sapi', 'Bakso',
            // Gol II — Tinggi Lemak
            'Daging sapi berlemak', 'Daging kambing berlemak', 'Bebek', 'Sosis', 'Corned beef', 'Salami', 'Bacon', 'Iga sapi berlemak',
            // Gol III — Lauk Nabati
            'Tahu', 'Tempe',
            // Gol IV — Sayur
            'Buncis', 'Brokoli', 'Kembang kol', 'Kacang panjang', 'Wortel', 'Bayam', 'Pokcoy', 'Sawi', 'Kangkung',
            // Gol V — Buah
            'Pepaya', 'Apel', 'Pear', 'Jeruk manis', 'Pisang ambon', 'Semangka', 'Melon', 'Anggur', 'Nanas', 'Belimbing', 'Strawberry',
        ];
    }

    /**
     * Isi "Makanan Umum" (bahan_makanan_umums) HANYA dengan daftar singkat di
     * atas — bahan lain yang mungkin sempat tercatat di sini (mis. dari
     * percobaan sebelumnya) DIHAPUS supaya tidak nyampur. Tiap bahan
     * dipasangkan ke tiap WaktuMakan yang cocok (Bahan::cocokUntukWaktu()) —
     * bahan yang dibatasi (mis. lauk hewani mentah hanya waktu utama)
     * otomatis tidak dipasangkan ke Selingan.
     */
    protected function seedBahanMakananUmum(): void
    {
        $namaList = $this->daftarMakananUmum();

        $bahanIds = Bahan::query()->where('aktif', true)->whereIn('nama', $namaList)->pluck('id', 'nama');

        BahanMakananUmum::query()->whereNotIn('bahan_id', $bahanIds->values())->delete();

        $waktuMakans = WaktuMakan::query()->where('aktif', true)->get(['id']);

        $urutan = 1;
        foreach ($bahanIds as $nama => $bahanId) {
            $bahan = Bahan::find($bahanId);

            foreach ($waktuMakans as $waktu) {
                if (! $bahan->cocokUntukWaktu($waktu->id)) {
                    continue;
                }

                BahanMakananUmum::query()->updateOrCreate(
                    ['waktu_makan_id' => $waktu->id, 'bahan_id' => $bahanId],
                    ['urutan' => $urutan, 'aktif' => true]
                );

                $urutan++;
            }
        }
    }

    public function run(): void
    {
        $this->fixGolonganLemakSedang();
        $this->hapusBahanRusak();
        $this->pindahkanKeLemakSedang();
        $this->tambahBahanRevisi();
        $this->seedBahanMakananUmum();
    }
}
