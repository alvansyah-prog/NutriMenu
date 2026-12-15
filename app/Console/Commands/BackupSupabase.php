<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;

/**
 * Backup seluruh isi database Supabase ke satu file .sql di komputer ini.
 *
 * Paket Free Supabase tidak punya backup otomatis yang bisa diunduh, dan
 * pg_dump tidak terpasang, jadi backup dibuat lewat PHP: berisi INSERT untuk
 * setiap baris semua tabel (urut induk -> anak) + penyesuaian sequence id.
 * Hanya MEMBACA Supabase, tidak mengubah apa pun.
 *
 * Dijalankan mingguan oleh Windows Task Scheduler (lihat backup-supabase.bat).
 */
class BackupSupabase extends Command
{
    protected $signature = 'nutrimenu:backup-supabase
        {--ke=supabase : Koneksi database yang di-backup}
        {--simpan=12 : Jumlah file backup terakhir yang disimpan (yang lebih lama dihapus)}';

    protected $description = 'Backup seluruh isi database Supabase ke storage/app/backup-supabase';

    /** Tabel yang punya kolom id (perlu penyesuaian sequence). */
    private array $adaId = [];

    /** Tabel sementara yang tidak perlu di-backup. */
    private array $lewati = ['sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs'];

    public function handle(): int
    {
        $db = DB::connection($this->option('ke'));
        $folder = storage_path('app/backup-supabase');
        if (! is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $file = $folder.DIRECTORY_SEPARATOR.'supabase-'.date('Y-m-d_His').'.sql';
        $sementara = $file.'.tmp';
        $out = fopen($sementara, 'w');

        try {
            $tabel = $this->urutkanMenurutForeignKey($db, $this->daftarTabel($db));

            fwrite($out, "-- Backup database Supabase NutriMenu\n");
            fwrite($out, '-- Dibuat: '.date('Y-m-d H:i:s')."\n");
            fwrite($out, '-- Tabel: '.count($tabel)."\n--\n");
            fwrite($out, "-- CARA MEMULIHKAN (ke database kosong yang sudah di-`php artisan migrate`):\n");
            fwrite($out, "--   hapus tanda -- pada baris TRUNCATE di bawah supaya data hasil seeder diganti\n");
            fwrite($out, "--   isi backup ini, lalu jalankan file ini (psql / SQL Editor Supabase).\n");
            fwrite($out, "--   Tanpa TRUNCATE, baris yang id-nya sudah ada dilewati (ON CONFLICT DO NOTHING).\n\n");
            fwrite($out, "BEGIN;\n\n");
            fwrite($out, '-- TRUNCATE '.implode(', ', array_map(fn ($t) => $this->q($t), $tabel))." RESTART IDENTITY CASCADE;\n\n");

            $ringkasan = [];
            foreach ($tabel as $t) {
                $ringkasan[] = [$t, $this->tulisTabel($db, $out, $t)];
            }

            fwrite($out, "\n-- Sesuaikan penghitung id\n");
            foreach (array_intersect($tabel, $this->adaId) as $t) {
                $seq = $db->selectOne('SELECT pg_get_serial_sequence(?, ?) AS s', [$this->q($t), 'id'])->s ?? null;
                if ($seq) {
                    fwrite($out, "SELECT setval('{$seq}', COALESCE((SELECT MAX(id) FROM {$this->q($t)}), 1), (SELECT MAX(id) FROM {$this->q($t)}) IS NOT NULL);\n");
                }
            }
            fwrite($out, "\nCOMMIT;\n");
            fclose($out);
            rename($sementara, $file);
        } catch (\Throwable $e) {
            fclose($out);
            @unlink($sementara);
            $this->error('Backup GAGAL: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->table(['Tabel', 'Baris'], $ringkasan);
        $this->info('Backup tersimpan: '.$file.' ('.round(filesize($file) / 1024).' KB)');
        $this->hapusBackupLama($folder);

        return self::SUCCESS;
    }

    private function tulisTabel(Connection $db, $out, string $t): int
    {
        $kolom = collect($db->select(
            'SELECT column_name, data_type FROM information_schema.columns WHERE table_schema = ? AND table_name = ? ORDER BY ordinal_position',
            ['public', $t]
        ))->pluck('data_type', 'column_name')->all();

        $daftarKolom = implode(', ', array_map(fn ($k) => $this->q($k), array_keys($kolom)));
        $pdo = $db->getPdo();
        $query = $db->table($t);
        if (isset($kolom['id'])) {
            $query->orderBy('id');
            $this->adaId[] = $t;
        }

        fwrite($out, "-- {$t}\n");
        $n = 0;
        foreach ($query->cursor() as $row) {
            $nilai = [];
            foreach ($kolom as $k => $tipe) {
                $v = $row->$k;
                $nilai[] = match (true) {
                    $v === null => 'NULL',
                    is_bool($v) => $v ? 'TRUE' : 'FALSE',
                    is_int($v) || is_float($v) => (string) $v,
                    default => $pdo->quote((string) $v),
                };
            }
            fwrite($out, "INSERT INTO {$this->q($t)} ({$daftarKolom}) VALUES (".implode(', ', $nilai).") ON CONFLICT DO NOTHING;\n");
            $n++;
        }
        fwrite($out, "\n");

        return $n;
    }

    private function hapusBackupLama(string $folder): void
    {
        $simpan = max(1, (int) $this->option('simpan'));
        $file = glob($folder.DIRECTORY_SEPARATOR.'supabase-*.sql') ?: [];
        rsort($file); // nama berisi tanggal, terbaru di depan
        foreach (array_slice($file, $simpan) as $lama) {
            @unlink($lama);
            $this->line('Backup lama dihapus: '.basename($lama));
        }
    }

    private function q(string $nama): string
    {
        return '"'.str_replace('"', '""', $nama).'"';
    }

    private function daftarTabel(Connection $db): array
    {
        $semua = collect($db->select(
            "SELECT table_name AS nama FROM information_schema.tables WHERE table_schema = 'public' AND table_type = 'BASE TABLE'"
        ))->pluck('nama')->all();

        return array_values(array_diff($semua, $this->lewati));
    }

    /** Induk dulu baru anak, supaya foreign key tidak gagal saat dipulihkan. */
    private function urutkanMenurutForeignKey(Connection $db, array $tabel): array
    {
        $relasi = $db->select("
            SELECT DISTINCT tc.table_name AS anak, ccu.table_name AS induk
            FROM information_schema.table_constraints tc
            JOIN information_schema.constraint_column_usage ccu
              ON tc.constraint_name = ccu.constraint_name AND tc.table_schema = ccu.table_schema
            WHERE tc.constraint_type = 'FOREIGN KEY' AND tc.table_schema = 'public'
        ");

        $induk = array_fill_keys($tabel, []);
        foreach ($relasi as $r) {
            if ($r->anak !== $r->induk && isset($induk[$r->anak], $induk[$r->induk])) {
                $induk[$r->anak][] = $r->induk;
            }
        }

        $hasil = [];
        while ($induk) {
            $siap = array_keys(array_filter($induk, fn ($p) => ! array_diff($p, $hasil)));
            if (! $siap) {
                $siap = array_keys($induk);
            }
            sort($siap);
            foreach ($siap as $t) {
                $hasil[] = $t;
                unset($induk[$t]);
            }
        }

        return $hasil;
    }
}
