<?php

namespace App\Console\Commands;

use App\Models\TkpiMakanan;
use Illuminate\Console\Command;

class ImportTkpi extends Command
{
    /**
     * Import data TKPI (Tabel Komposisi Pangan Indonesia) dari file CSV.
     * Kolom header CSV harus sama persis dengan nama kolom tabel
     * tkpi_makanans (lihat migration create_tkpi_makanans_table), mis.:
     * kode,nama,kategori,energi_kkal,protein_g,lemak_g,karbohidrat_g,...
     *
     * Baris di-upsert berdasarkan "kode" — jalan berkali-kali dengan file
     * yang sama aman (tidak menduplikasi), dan bisa dipakai untuk update
     * sebagian data (mis. menambah kolom vitamin belakangan).
     */
    protected $signature = 'tkpi:import {file : Path ke file CSV} {--percaya : Tandai data sudah dari sumber terpercaya (matikan flag perlu_verifikasi); defaultnya diberi tanda perlu verifikasi}';

    protected $description = 'Import/perbarui data TKPI dari file CSV ke tabel tkpi_makanans';

    protected array $kolomDiterima = [
        'kode', 'nama', 'kategori', 'bdd_persen', 'sumber_pustaka',
        'air_g', 'energi_kkal', 'protein_g', 'lemak_g', 'karbohidrat_g', 'serat_g', 'abu_g',
        'kalsium_mg', 'fosfor_mg', 'besi_mg', 'natrium_mg', 'kalium_mg', 'tembaga_mg', 'seng_mg',
        'retinol_mcg', 'betakaroten_mcg', 'karotentotal_mcg',
        'tiamin_mg', 'riboflavin_mg', 'niasin_mg', 'vitamin_c_mg',
    ];

    public function handle(): int
    {
        $path = $this->argument('file');

        if (!is_file($path) || !is_readable($path)) {
            $this->error("File tidak ditemukan atau tidak bisa dibaca: {$path}");

            return self::FAILURE;
        }

        $handle = fopen($path, 'r');
        $header = fgetcsv($handle);

        if (!$header) {
            $this->error('File CSV kosong atau header tidak terbaca.');
            fclose($handle);

            return self::FAILURE;
        }

        $header = array_map(fn ($h) => trim(strtolower($h)), $header);
        $kolomDipakai = array_intersect($header, $this->kolomDiterima);

        if (!in_array('kode', $kolomDipakai) || !in_array('nama', $kolomDipakai)) {
            $this->error('CSV wajib punya kolom "kode" dan "nama".');
            fclose($handle);

            return self::FAILURE;
        }

        $jumlahBaris = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $data = [];
            foreach ($header as $i => $kolom) {
                if (in_array($kolom, $this->kolomDiterima) && isset($row[$i]) && $row[$i] !== '') {
                    $data[$kolom] = $row[$i];
                }
            }

            if (empty($data['kode']) || empty($data['nama'])) {
                continue;
            }

            $data['perlu_verifikasi'] = !$this->option('percaya');

            TkpiMakanan::query()->updateOrCreate(
                ['kode' => $data['kode']],
                $data
            );

            $jumlahBaris++;
        }

        fclose($handle);

        $this->info("Selesai — {$jumlahBaris} baris TKPI diimpor/diperbarui.");

        return self::SUCCESS;
    }
}
