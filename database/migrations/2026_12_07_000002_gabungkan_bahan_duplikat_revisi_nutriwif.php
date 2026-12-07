<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Lanjutan revisi NutriWIF: bahan dobel di golongan yang sama dinonaktifkan,
 * digabung ke bahan utama yang namanya sesuai PDF. Supaya lembar cetak
 * rencana LAMA tidak kehilangan bahan (cetak hanya menampilkan bahan aktif),
 * semua rujukan ke bahan dobel di perencanaans.bahan_pilihan/bahan_porsi,
 * bahan_makanan_umums, dan food_recall_items dialihkan dulu ke bahan utama.
 */
return new class extends Migration
{
    // [nama golongan, sub, nama bahan dobel, nama bahan utama]
    private array $duplikat = [
        ['Gol II — Lauk Hewani', 'Rendah Lemak', 'Daging ayam tanpa kulit', 'Ayam tanpa kulit'],
        ['Gol III — Lauk Nabati', null, 'Tempe kedelai', 'Tempe'],
        ['Gol V — Buah', null, 'Apel merah', 'Apel'],
    ];

    public function up(): void
    {
        foreach ($this->duplikat as [$namaGolongan, $sub, $namaDobel, $namaUtama]) {
            $golongan = DB::table('golongans')->where('nama', $namaGolongan)
                ->when($sub === null, fn ($q) => $q->whereNull('sub'), fn ($q) => $q->where('sub', $sub))
                ->first();
            if (!$golongan) {
                continue;
            }

            $dobel = DB::table('bahans')->where('golongan_id', $golongan->id)->where('nama', $namaDobel)->first();
            $utama = DB::table('bahans')->where('golongan_id', $golongan->id)->where('nama', $namaUtama)->first();
            if (!$dobel || !$utama) {
                continue;
            }

            $this->alihkanPerencanaan($golongan->id, (int) $dobel->id, (int) $utama->id);
            $this->alihkanBahanMakananUmum((int) $dobel->id, (int) $utama->id);

            DB::table('food_recall_items')->where('bahan_id', $dobel->id)->update(['bahan_id' => $utama->id]);

            DB::table('bahans')->where('id', $dobel->id)->update(['aktif' => false, 'updated_at' => now()]);
        }
    }

    private function alihkanPerencanaan(int $golonganId, int $dobelId, int $utamaId): void
    {
        foreach (DB::table('perencanaans')->get(['id', 'bahan_pilihan', 'bahan_porsi']) as $p) {
            $pilihan = json_decode($p->bahan_pilihan ?? '[]', true) ?: [];
            $porsi = json_decode($p->bahan_porsi ?? '[]', true) ?: [];
            $berubah = false;

            foreach ($pilihan as $slot => $perGolongan) {
                $ids = array_map('intval', (array) ($perGolongan[$golonganId] ?? []));
                if (!in_array($dobelId, $ids)) {
                    continue;
                }
                $ids = array_values(array_unique(array_map(fn ($id) => $id === $dobelId ? $utamaId : $id, $ids)));
                $pilihan[$slot][$golonganId] = $ids;
                $berubah = true;
            }

            foreach ($porsi as $slot => $perGolongan) {
                $perBahan = $perGolongan[$golonganId] ?? null;
                if (!is_array($perBahan) || !array_key_exists($dobelId, $perBahan)) {
                    continue;
                }
                // Kalau bahan utama sudah punya porsi sendiri, porsinya dijumlahkan.
                $nilaiDobel = $perBahan[$dobelId];
                unset($perBahan[$dobelId]);
                if ($nilaiDobel !== null && $nilaiDobel !== '') {
                    $perBahan[$utamaId] = (float) ($perBahan[$utamaId] ?? 0) + (float) $nilaiDobel;
                }
                $porsi[$slot][$golonganId] = $perBahan;
                $berubah = true;
            }

            if ($berubah) {
                DB::table('perencanaans')->where('id', $p->id)->update([
                    'bahan_pilihan' => json_encode($pilihan),
                    'bahan_porsi' => json_encode($porsi),
                ]);
            }
        }
    }

    private function alihkanBahanMakananUmum(int $dobelId, int $utamaId): void
    {
        foreach (DB::table('bahan_makanan_umums')->where('bahan_id', $dobelId)->get() as $row) {
            $sudahAda = DB::table('bahan_makanan_umums')
                ->where('waktu_makan_id', $row->waktu_makan_id)->where('bahan_id', $utamaId)->exists();

            if ($sudahAda) {
                DB::table('bahan_makanan_umums')->where('id', $row->id)->delete();
            } else {
                DB::table('bahan_makanan_umums')->where('id', $row->id)->update(['bahan_id' => $utamaId]);
            }
        }
    }

    public function down(): void
    {
        // Pengalihan rujukan tidak dibalik; cukup aktifkan lagi bahan dobelnya.
        foreach ($this->duplikat as [, , $namaDobel]) {
            DB::table('bahans')->where('nama', $namaDobel)->update(['aktif' => true]);
        }
    }
};
