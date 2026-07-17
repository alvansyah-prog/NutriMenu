<?php

use App\Models\Perencanaan;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Ulangi pembersihan porsi nyangkut di slot 0% (lihat migration
     * cleanup_porsi_pada_slot_nol_persen) — ketahuan masih ada rencana baru
     * yang kena karena wizard sebelumnya belum mencegah entri porsi manual
     * langsung ke kolom yang persennya 0%.
     */
    public function up(): void
    {
        Perencanaan::query()->each(function (Perencanaan $perencanaan) {
            $slots = $perencanaan->slots ?? [];
            $porsi = $perencanaan->porsi ?? [];
            $berubah = false;

            foreach ($slots as $index => $slot) {
                if ((float) ($slot['persen'] ?? 0) !== 0.0) {
                    continue;
                }

                foreach ($porsi as $golonganId => $slotPorsi) {
                    if (array_key_exists((string) $index, $slotPorsi) || array_key_exists($index, $slotPorsi)) {
                        unset($porsi[$golonganId][$index], $porsi[$golonganId][(string) $index]);
                        $berubah = true;
                    }
                }
            }

            if ($berubah) {
                $perencanaan->update(['porsi' => $porsi]);
            }
        });
    }

    public function down(): void
    {
        // Tidak reversible — porsi yang dibersihkan adalah data yang keliru (nyangkut di slot 0%).
    }
};
