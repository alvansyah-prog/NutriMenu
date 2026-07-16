<?php

use App\Models\Perencanaan;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Slot dengan persen 0% seharusnya tidak punya porsi tersisa — bersihkan
     * sisa porsi yang nyangkut dari rencana lama sebelum aturan ini ada
     * (mis. dari fitur "Total Porsi" yang dulu ikut menyebar ke slot 0%).
     * Tidak reversible karena porsi yang dihapus memang data yang keliru.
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
