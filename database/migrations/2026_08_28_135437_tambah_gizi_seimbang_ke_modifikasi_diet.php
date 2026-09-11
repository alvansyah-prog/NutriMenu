<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Menambahkan "Gizi Seimbang" ke Modifikasi Diet — acuan umum (Pedoman
     * Gizi Seimbang/Isi Piringku) untuk pasien tanpa pembatasan makanan
     * khusus. Idempoten (updateOrInsert per nama).
     */
    public function up(): void
    {
        $urutanBaru = (int) (DB::table('modifikasi_diets')->max('urutan') ?? 0) + 1;

        DB::table('modifikasi_diets')->updateOrInsert(
            ['nama' => 'Gizi Seimbang'],
            [
                'makanan_pokok' => 'Beras, beras merah/pecah kulit, jagung, ubi, kentang, roti, mi, pasta — variasikan sumber karbohidrat',
                'protein_hewani' => 'Ikan, ayam, daging, telur — utamakan yang rendah lemak, batasi gorengan',
                'protein_nabati' => 'Tempe, tahu, kacang-kacangan',
                'sayuran' => 'Aneka sayuran, minimal 3-4 porsi/hari, variasikan warna',
                'buah' => 'Aneka buah, minimal 2-3 porsi/hari',
                'lemak' => 'Minyak nabati secukupnya, batasi gorengan dan santan kental',
                'keterangan' => 'Prinsip Isi Piringku: 1/2 piring sayur & buah, 1/2 piring makanan pokok & lauk. Minum air putih cukup, batasi gula/garam/lemak berlebih, aktivitas fisik teratur.',
                'urutan' => $urutanBaru,
                'aktif' => true,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        DB::table('modifikasi_diets')->where('nama', 'Gizi Seimbang')->delete();
    }
};
