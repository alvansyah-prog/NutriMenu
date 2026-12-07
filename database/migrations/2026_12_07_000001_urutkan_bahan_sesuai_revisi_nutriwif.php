<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Revisi NutriWIF (PDF dari dr. Widati, 30 Sep 2026): urutan bahan di kartu
 * "Pilih Bahan Makanan per Waktu Makan untuk Lembar Cetak" (dan otomatis juga
 * di lembar cetak + daftar selingan, karena semuanya urut Golongan.urutan lalu
 * Bahan.urutan) disesuaikan dengan daftar di PDF. Bahan yang disebut di PDF
 * ditaruh paling atas sesuai urutannya, bahan lain tetap ada "di bawahnya"
 * dengan urutan relatif seperti sebelumnya.
 *
 * Minyak canola & minyak sayur belum ada di master Bahan — ditambahkan dengan
 * takaran yang sama seperti Minyak goreng (1 porsi = 5 g = 1 sendok teh).
 *
 * Hanya mengubah kolom urutan (bisa diedit ulang dari Master Data > Bahan),
 * tidak menyentuh pilihan bahan di Perencanaan yang sudah tersimpan.
 */
return new class extends Migration
{
    // [nama golongan, sub golongan] => nama bahan sesuai urutan PDF
    private array $urutanPdf = [
        ['Gol I — Karbohidrat', null, [
            'Nasi putih', 'Roti gandum', 'Kentang', 'Ubi', 'Roti putih', 'Oatmeal', 'Crackers', 'Mi basah',
        ]],
        ['Gol II — Lauk Hewani', 'Rendah Lemak', [
            'Ayam tanpa kulit', 'Putih telur ayam', 'Ikan', 'Daging sapi (bagian rendah lemak)',
        ]],
        ['Gol II — Lauk Hewani', 'Lemak Sedang', [
            'Ayam dengan kulit', 'Telur ayam', 'Bakso',
        ]],
        ['Gol II — Lauk Hewani', 'Tinggi Lemak', [
            'Daging sapi berlemak', 'Kuning telur ayam', 'Daging kambing berlemak',
        ]],
        ['Gol III — Lauk Nabati', null, [
            'Tempe', 'Tahu', 'Kacang kedelai', 'Kacang tanah', 'Kacang almond',
        ]],
        ['Gol V — Buah', null, [
            'Pepaya', 'Apel', 'Pear', 'Jeruk manis', 'Melon', 'Semangka', 'Nanas',
        ]],
        ['Gol VII — Minyak/Lemak', null, [
            'Minyak zaitun', 'Minyak canola', 'Minyak sayur', 'Minyak goreng', 'Minyak kelapa sawit',
        ]],
    ];

    private array $minyakBaru = ['Minyak canola', 'Minyak sayur'];

    public function up(): void
    {
        foreach ($this->urutanPdf as [$namaGolongan, $sub, $namaBahans]) {
            $golongan = DB::table('golongans')->where('nama', $namaGolongan)
                ->when($sub === null, fn ($q) => $q->whereNull('sub'), fn ($q) => $q->where('sub', $sub))
                ->first();
            if (!$golongan) {
                continue;
            }

            if ($namaGolongan === 'Gol VII — Minyak/Lemak') {
                $this->tambahMinyakBaru($golongan->id);
            }

            $bahans = DB::table('bahans')->where('golongan_id', $golongan->id)
                ->orderBy('urutan')->orderBy('id')->get();

            // Bahan PDF dulu (sesuai urutan PDF), sisanya di bawah dengan urutan lama.
            $terurut = collect();
            foreach ($namaBahans as $nama) {
                $bahan = $bahans->first(fn ($b) => mb_strtolower($b->nama) === mb_strtolower($nama));
                if ($bahan) {
                    $terurut->push($bahan);
                }
            }
            $idTerurut = $terurut->pluck('id')->all();
            $terurut = $terurut->concat($bahans->reject(fn ($b) => in_array($b->id, $idTerurut)));

            foreach ($terurut->values() as $i => $bahan) {
                DB::table('bahans')->where('id', $bahan->id)->update(['urutan' => ($i + 1) * 10]);
            }
        }
    }

    private function tambahMinyakBaru(int $golonganId): void
    {
        $acuan = DB::table('bahans')->where('golongan_id', $golonganId)->where('nama', 'Minyak goreng')->first();

        foreach ($this->minyakBaru as $nama) {
            if (DB::table('bahans')->where('golongan_id', $golonganId)->where('nama', $nama)->exists()) {
                continue;
            }

            DB::table('bahans')->insert([
                'golongan_id' => $golonganId,
                'nama' => $nama,
                'gram' => $acuan->gram ?? 5,
                'urt_jumlah' => $acuan->urt_jumlah ?? 1,
                'urt_satuan' => $acuan->urt_satuan ?? 'sendok teh',
                'waktu_ids' => $acuan->waktu_ids ?? null,
                'modifikasi_diet_larangan_ids' => $acuan->modifikasi_diet_larangan_ids ?? null,
                'urutan' => 0,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Urutan lama tidak disimpan; cukup hapus minyak yang ditambahkan di sini.
        DB::table('bahans')->whereIn('nama', $this->minyakBaru)->delete();
    }
};
