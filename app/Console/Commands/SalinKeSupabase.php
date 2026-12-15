<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;

/**
 * Tambahkan data kerja dari database lokal (MySQL) ke Supabase (PostgreSQL):
 * pasien (+ diagnosis & modifikasi diet-nya), perencanaan, TKPI, dan riwayat
 * food recall.
 *
 * - MASTER DATA SUPABASE TIDAK DISENTUH (golongan, bahan, waktu makan, edukasi,
 *   kategori diagnosis, modifikasi diet, template, pengaturan, user, dst).
 * - Tidak ada data Supabase yang dihapus/diubah; hanya baris baru yang ditambah.
 * - ID master data di lokal & Supabase berbeda, jadi setiap rujukan ke master
 *   data diterjemahkan lewat NAMA. Rujukan yang tidak ketemu padanannya
 *   dilaporkan (dan dibuang dari baris itu), bukan ditebak.
 * - Data yang sudah pernah disalin dikenali (nama/tanggal + waktu dibuat), jadi
 *   perintah ini aman dijalankan ulang tanpa membuat dobel.
 * - Semua dalam satu transaksi; hasil ditampilkan dulu, disimpan setelah konfirmasi.
 */
class SalinKeSupabase extends Command
{
    protected $signature = 'nutrimenu:salin-ke-supabase
        {--dari=mysql : Koneksi sumber (database lokal)}
        {--ke=supabase : Koneksi tujuan (PostgreSQL / Supabase)}
        {--cek : Hanya tampilkan apa yang akan ditambahkan, tanpa menyimpan}
        {--tambah-bahan-hilang : Bahan lokal yang dipakai data pasien tapi belum ada di Supabase ikut ditambahkan (bahan lain tidak diubah)}
        {--force : Simpan tanpa konfirmasi}';

    protected $description = 'Tambahkan pasien, perencanaan, TKPI & riwayat food recall dari lokal ke Supabase (master data Supabase tidak disentuh)';

    private Connection $dari;

    private Connection $ke;

    /** Peta ID lokal => ID Supabase, per jenis. */
    private array $peta = [];

    /** Rujukan master data lokal yang tidak ketemu di Supabase: [jenis => [id lokal => label]] */
    private array $tidakKetemu = [];

    /** Ringkasan per tabel: [tabel => [lokal, sudah ada, ditambah, dilewati]] */
    private array $ringkasan = [];

    private array $catatan = [];

    private array $tipeKolom = [];

    public function handle(): int
    {
        $this->dari = DB::connection($this->option('dari'));
        $this->ke = DB::connection($this->option('ke'));

        if ($this->ke->getDriverName() !== 'pgsql') {
            $this->error("Koneksi tujuan '{$this->option('ke')}' bukan PostgreSQL.");

            return self::FAILURE;
        }

        $this->ke->beginTransaction();
        try {
            $this->petakanMasterData();
            $this->salinTkpi();
            $this->salinPasien();
            $this->salinPivotPasien('pasien_kategori_diagnosis_gizi', 'kategori_diagnosis_gizi_id', 'kategori');
            $this->salinPivotPasien('pasien_modifikasi_diet', 'modifikasi_diet_id', 'modifikasi');
            $this->salinPerencanaan();
            $this->salinFoodRecall();
        } catch (\Throwable $e) {
            $this->ke->rollBack();
            $this->error('Gagal, tidak ada yang disimpan ke Supabase: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->tampilkanHasil();
        $total = array_sum(array_column($this->ringkasan, 2));

        if ($this->option('cek')) {
            $this->ke->rollBack();
            $this->info("Mode cek: {$total} baris AKAN ditambahkan. Belum ada yang disimpan.");

            return self::SUCCESS;
        }
        if ($total === 0) {
            $this->ke->rollBack();
            $this->info('Tidak ada data baru untuk ditambahkan.');

            return self::SUCCESS;
        }
        if (! $this->option('force') && ! $this->confirm("Simpan {$total} baris baru ke Supabase? (data Supabase yang sudah ada tidak diubah)")) {
            $this->ke->rollBack();
            $this->warn('Dibatalkan, tidak ada yang disimpan.');

            return self::FAILURE;
        }

        $this->ke->commit();
        $this->info("Selesai. {$total} baris baru tersimpan di Supabase.");

        return self::SUCCESS;
    }

    // ------------------------------------------------------------------
    // Pemetaan master data lewat nama
    // ------------------------------------------------------------------

    private function petakanMasterData(): void
    {
        $this->petakan('golongan', 'golongans', fn ($r) => [$r->nama, $r->sub]);
        $this->petakan('waktu', 'waktu_makans', fn ($r) => [$r->nama]);
        $this->petakan('kategori', 'kategori_diagnosis_gizis', fn ($r) => [$r->nama]);
        $this->petakan('modifikasi', 'modifikasi_diets', fn ($r) => [$r->nama]);
        $this->petakan('edukasi', 'edukasis', fn ($r) => [$r->teks]);

        // Bahan: dicocokkan per golongan (yang sudah dipetakan) + nama.
        $ke = [];
        foreach ($this->ke->table('bahans')->orderBy('id')->get(['id', 'golongan_id', 'nama']) as $r) {
            $ke[$this->kunci($r->golongan_id, $r->nama)] ??= $r->id;
        }
        foreach ($this->dari->table('bahans')->get(['id', 'golongan_id', 'nama']) as $r) {
            $gol = $this->peta['golongan'][$r->golongan_id] ?? null;
            $this->peta['bahan'][$r->id] = $gol === null ? null : ($ke[$this->kunci($gol, $r->nama)] ?? null);
            $this->label['bahan'][$r->id] = $r->nama;
        }
    }

    private array $label = [];

    private function petakan(string $jenis, string $tabel, callable $kunciDari): void
    {
        $ke = [];
        foreach ($this->ke->table($tabel)->orderBy('id')->get() as $r) {
            $ke[$this->kunci(...$kunciDari($r))] ??= $r->id;
        }
        foreach ($this->dari->table($tabel)->get() as $r) {
            $bagian = $kunciDari($r);
            $this->peta[$jenis][$r->id] = $ke[$this->kunci(...$bagian)] ?? null;
            $this->label[$jenis][$r->id] = trim(implode(' ', array_filter($bagian)));
        }
    }

    private function kunci(...$bagian): string
    {
        return mb_strtolower(preg_replace('/\s+/u', ' ', trim(implode('|', array_map(fn ($b) => trim((string) $b), $bagian)))));
    }

    /** ID master lokal -> ID Supabase; null (dan dicatat) bila tidak ada padanannya. */
    private function ref(string $jenis, $idLokal, string $dipakaiDi): ?int
    {
        if ($idLokal === null || $idLokal === '') {
            return null;
        }
        $id = $this->peta[$jenis][$idLokal] ?? null;
        if ($id === null && $jenis === 'bahan' && $this->option('tambah-bahan-hilang')) {
            $id = $this->tambahBahan((int) $idLokal);
        }
        if ($id === null) {
            $label = $this->label[$jenis][$idLokal] ?? '(sudah tidak ada di lokal)';
            $this->tidakKetemu[$jenis][$idLokal]['label'] = $label;
            $this->tidakKetemu[$jenis][$idLokal]['dipakai'][$dipakaiDi] = true;
        }

        return $id;
    }

    /** Salin satu bahan lokal yang belum ada ke Supabase (golongan/waktu/larangan/TKPI dipetakan lewat nama). */
    private function tambahBahan(int $idLokal): ?int
    {
        $r = $this->dari->table('bahans')->find($idLokal);
        $gol = $r ? ($this->peta['golongan'][$r->golongan_id] ?? null) : null;
        if ($gol === null) {
            return null;
        }

        $d = (array) $r;
        $d['golongan_id'] = $gol;
        $d['tkpi_makanan_id'] = $r->tkpi_makanan_id === null ? null : ($this->peta['tkpi'][$r->tkpi_makanan_id] ?? null);
        $d['waktu_ids'] = $this->petakanDaftar($r->waktu_ids, 'waktu', 'waktu makan bahan baru', false);
        $d['modifikasi_diet_larangan_ids'] = $this->petakanDaftar($r->modifikasi_diet_larangan_ids, 'modifikasi', 'larangan bahan baru', false);

        $id = $this->sisipkan('bahans', $d);
        $this->peta['bahan'][$idLokal] = $id;
        $this->bahanBaru[] = $r->nama;
        $s = $this->ringkasan['Bahan baru (belum ada di Supabase)'] ?? [0, 0, 0, 0];
        $this->ringkasan['Bahan baru (belum ada di Supabase)'] = [$s[0] + 1, 0, $s[2] + 1, 0];

        return $id;
    }

    private array $bahanBaru = [];

    // ------------------------------------------------------------------
    // Penyalinan
    // ------------------------------------------------------------------

    private function salinTkpi(): void
    {
        $ada = [];
        foreach ($this->ke->table('tkpi_makanans')->get(['id', 'kode', 'nama']) as $r) {
            $ada[$this->kunci($r->kode, $r->nama)] = $r->id;
        }

        $s = [0, 0, 0, 0];
        foreach ($this->dari->table('tkpi_makanans')->orderBy('id')->get() as $r) {
            $s[0]++;
            $k = $this->kunci($r->kode, $r->nama);
            if (isset($ada[$k])) {
                $this->peta['tkpi'][$r->id] = $ada[$k];
                $s[1]++;
                continue;
            }
            $this->peta['tkpi'][$r->id] = $ada[$k] = $this->sisipkan('tkpi_makanans', (array) $r);
            $s[2]++;
        }
        $this->ringkasan['TKPI (tkpi_makanans)'] = $s;
    }

    private function salinPasien(): void
    {
        $ada = [];
        foreach ($this->ke->table('pasiens')->get(['id', 'nama', 'created_at']) as $r) {
            $ada[$this->kunci($r->nama, $this->waktu($r->created_at))] = $r->id;
        }

        $s = [0, 0, 0, 0];
        foreach ($this->dari->table('pasiens')->orderBy('id')->get() as $r) {
            $s[0]++;
            $k = $this->kunci($r->nama, $this->waktu($r->created_at));
            if (isset($ada[$k])) {
                $this->peta['pasien'][$r->id] = $ada[$k];
                $s[1]++;
                continue;
            }
            $this->peta['pasien'][$r->id] = $this->sisipkan('pasiens', (array) $r);
            $s[2]++;
        }
        $this->ringkasan['Pasien'] = $s;
    }

    private function salinPivotPasien(string $tabel, string $kolom, string $jenis): void
    {
        $s = [0, 0, 0, 0];
        foreach ($this->dari->table($tabel)->orderBy('id')->get() as $r) {
            $s[0]++;
            $pasien = $this->peta['pasien'][$r->pasien_id] ?? null;
            $master = $this->ref($jenis, $r->$kolom, 'diagnosis/diet pasien');
            if ($pasien === null || $master === null) {
                $s[3]++;
                continue;
            }
            if ($this->ke->table($tabel)->where('pasien_id', $pasien)->where($kolom, $master)->exists()) {
                $s[1]++;
                continue;
            }
            $data = (array) $r;
            $data['pasien_id'] = $pasien;
            $data[$kolom] = $master;
            $this->sisipkan($tabel, $data);
            $s[2]++;
        }
        $this->ringkasan[$tabel === 'pasien_modifikasi_diet' ? 'Modifikasi diet pasien' : 'Diagnosis gizi pasien'] = $s;
    }

    private function salinPerencanaan(): void
    {
        $ada = $this->barisSebelumnya('perencanaans');
        $s = [0, 0, 0, 0];
        foreach ($this->dari->table('perencanaans')->orderBy('id')->get() as $r) {
            $s[0]++;
            $pasien = $this->peta['pasien'][$r->pasien_id] ?? null;
            if ($pasien === null) {
                $s[3]++;
                continue;
            }
            $sudah = $ada[$this->kunci($pasien, $this->tanggal($r->tanggal), $this->waktu($r->created_at))] ?? null;
            if ($sudah) {
                $this->peta['perencanaan'][$r->id] = $sudah;
                $s[1]++;
                continue;
            }

            $d = (array) $r;
            $d['pasien_id'] = $pasien;
            $d['slots'] = $this->petakanSlots($r->slots);
            $d['porsi'] = $this->petakanPorsi($r->porsi);
            $d['bahan_pilihan'] = $this->petakanBahanPilihan($r->bahan_pilihan);
            $d['bahan_porsi'] = $this->petakanBahanPorsi($r->bahan_porsi);
            $d['teks_override'] = $this->petakanTeksOverride($r->teks_override);
            $d['edukasi_ids'] = $this->petakanDaftar($r->edukasi_ids, 'edukasi', 'edukasi perencanaan');

            $this->peta['perencanaan'][$r->id] = $this->sisipkan('perencanaans', $d);
            $s[2]++;
        }
        $this->ringkasan['Perencanaan'] = $s;
    }

    private function salinFoodRecall(): void
    {
        $ada = $this->barisSebelumnya('food_recalls');
        $s = [0, 0, 0, 0];
        $baru = [];
        foreach ($this->dari->table('food_recalls')->orderBy('id')->get() as $r) {
            $s[0]++;
            $pasien = $this->peta['pasien'][$r->pasien_id] ?? null;
            if ($pasien === null) {
                $s[3]++;
                continue;
            }
            $sudah = $ada[$this->kunci($pasien, $this->tanggal($r->tanggal), $this->waktu($r->created_at))] ?? null;
            if ($sudah) {
                $s[1]++;
                continue;
            }
            $d = (array) $r;
            $d['pasien_id'] = $pasien;
            $d['perencanaan_id'] = $r->perencanaan_id === null ? null : ($this->peta['perencanaan'][$r->perencanaan_id] ?? null);
            $baru[$r->id] = $this->sisipkan('food_recalls', $d);
            $s[2]++;
        }
        $this->ringkasan['Food recall'] = $s;

        $s = [0, 0, 0, 0];
        foreach ($this->dari->table('food_recall_items')->orderBy('id')->get() as $r) {
            $s[0]++;
            $recall = $baru[$r->food_recall_id] ?? null;
            if ($recall === null) {
                $s[1]++; // induknya sudah ada / tidak disalin
                continue;
            }
            $d = (array) $r;
            $d['food_recall_id'] = $recall;
            $d['waktu_makan_id'] = $this->ref('waktu', $r->waktu_makan_id, 'food recall');
            $d['tkpi_makanan_id'] = $r->tkpi_makanan_id === null ? null : ($this->peta['tkpi'][$r->tkpi_makanan_id] ?? null);
            if ($r->bahan_id !== null) {
                $d['bahan_id'] = $this->ref('bahan', $r->bahan_id, 'food recall');
                if ($d['bahan_id'] === null) {
                    $s[3]++;
                    continue;
                }
            }
            $this->sisipkan('food_recall_items', $d);
            $s[2]++;
        }
        $this->ringkasan['Item food recall'] = $s;
    }

    // ------------------------------------------------------------------
    // Penerjemahan kolom JSON perencanaan
    // ------------------------------------------------------------------

    private function json(?string $v): ?array
    {
        if ($v === null || $v === '') {
            return null;
        }
        $d = json_decode($v, true);

        return is_array($d) ? $d : null;
    }

    private function keJson($v, ?string $asli): ?string
    {
        if ($asli === null) {
            return null;
        }

        return json_encode($v === [] ? new \stdClass : $v, JSON_UNESCAPED_UNICODE);
    }

    /** [{waktu_makan_id, nama, jam, persen}, ...] */
    private function petakanSlots(?string $v): ?string
    {
        $d = $this->json($v);
        if ($d === null) {
            return $v;
        }
        foreach ($d as $i => $slot) {
            if (is_array($slot) && array_key_exists('waktu_makan_id', $slot)) {
                $d[$i]['waktu_makan_id'] = $this->ref('waktu', $slot['waktu_makan_id'], 'slot perencanaan');
            }
        }

        return json_encode($d, JSON_UNESCAPED_UNICODE);
    }

    /** {golongan_id: {slot: porsi}} */
    private function petakanPorsi(?string $v): ?string
    {
        $d = $this->json($v);
        if ($d === null) {
            return $v;
        }
        $hasil = [];
        foreach ($d as $gol => $isi) {
            $g = $this->ref('golongan', $gol, 'porsi perencanaan');
            if ($g !== null) {
                $hasil[$g] = $isi;
            }
        }

        return $this->keJson($hasil, $v);
    }

    /** {slot: {golongan_id: [bahan_id, ...]}} */
    private function petakanBahanPilihan(?string $v): ?string
    {
        $d = $this->json($v);
        if ($d === null) {
            return $v;
        }
        $hasil = [];
        foreach ($d as $slot => $perGol) {
            if (! is_array($perGol)) {
                continue;
            }
            foreach ($perGol as $gol => $daftar) {
                $g = $this->ref('golongan', $gol, 'pilihan bahan perencanaan');
                if ($g === null || ! is_array($daftar)) {
                    continue;
                }
                $hasil[$slot][$g] = [];
                foreach ($daftar as $b) {
                    $id = $this->ref('bahan', $b, 'pilihan bahan perencanaan');
                    if ($id !== null) {
                        $hasil[$slot][$g][] = (string) $id;
                    }
                }
            }
        }

        return $this->keJson($hasil, $v);
    }

    /** {slot: {golongan_id: {bahan_id: porsi}}} */
    private function petakanBahanPorsi(?string $v): ?string
    {
        $d = $this->json($v);
        if ($d === null) {
            return $v;
        }
        $hasil = [];
        foreach ($d as $slot => $perGol) {
            if (! is_array($perGol)) {
                continue;
            }
            foreach ($perGol as $gol => $perBahan) {
                $g = $this->ref('golongan', $gol, 'porsi bahan perencanaan');
                if ($g === null || ! is_array($perBahan)) {
                    continue;
                }
                $hasil[$slot][$g] = [];
                foreach ($perBahan as $b => $porsi) {
                    // Entri tanpa porsi tidak berpengaruh; jangan laporkan bahannya.
                    $id = $porsi === null ? ($this->peta['bahan'][$b] ?? null) : $this->ref('bahan', $b, 'porsi bahan perencanaan');
                    if ($id !== null) {
                        $hasil[$slot][$g][$id] = $porsi;
                    }
                }
                if ($hasil[$slot][$g] === []) {
                    $hasil[$slot][$g] = new \stdClass;
                }
            }
        }

        return $this->keJson($hasil, $v);
    }

    /** {slot: {golongan_id | 'camilan': teks}} */
    private function petakanTeksOverride(?string $v): ?string
    {
        $d = $this->json($v);
        if ($d === null) {
            return $v;
        }
        $hasil = [];
        foreach ($d as $slot => $perKey) {
            if (! is_array($perKey)) {
                continue;
            }
            foreach ($perKey as $key => $teks) {
                if (is_numeric($key)) {
                    $key = $this->ref('golongan', $key, 'teks cetak perencanaan');
                    if ($key === null) {
                        continue;
                    }
                }
                $hasil[$slot][$key] = $teks;
            }
        }

        return $this->keJson($hasil, $v);
    }

    /** [id, ...] */
    private function petakanDaftar(?string $v, string $jenis, string $dipakaiDi, bool $sebagaiString = true): ?string
    {
        $d = $this->json($v);
        if ($d === null) {
            return $v;
        }
        $hasil = [];
        foreach ($d as $id) {
            $baru = $this->ref($jenis, $id, $dipakaiDi);
            if ($baru !== null) {
                $hasil[] = $sebagaiString ? (string) $baru : $baru;
            }
        }

        // Kolom bahan memakai null (bukan []) untuk "berlaku semua".
        return ! $sebagaiString && $hasil === [] ? null : json_encode($hasil);
    }

    // ------------------------------------------------------------------
    // Utilitas
    // ------------------------------------------------------------------

    /** Sisipkan baris tanpa id (Supabase yang memberi id baru); kembalikan id baru. */
    private function sisipkan(string $tabel, array $data): int
    {
        $tipe = $this->tipeKolom[$tabel] ??= collect($this->ke->select(
            'SELECT column_name, data_type FROM information_schema.columns WHERE table_schema = ? AND table_name = ?',
            ['public', $tabel]
        ))->pluck('data_type', 'column_name')->all();

        unset($data['id']);
        $data = array_intersect_key($data, $tipe);
        foreach ($data as $k => $v) {
            if ($v !== null && $tipe[$k] === 'boolean') {
                $data[$k] = $v ? 'true' : 'false';
            } elseif (is_string($v) && str_starts_with($v, '0000-00-00')) {
                $data[$k] = null;
            }
        }

        return (int) $this->ke->table($tabel)->insertGetId($data);
    }

    /**
     * Baris yang SUDAH ada di Supabase sebelum penyalinan ini (kunci pasien+tanggal+dibuat),
     * supaya data kembar di lokal tetap ikut tersalin semua.
     */
    private function barisSebelumnya(string $tabel): array
    {
        $ada = [];
        foreach ($this->ke->table($tabel)->get(['id', 'pasien_id', 'tanggal', 'created_at']) as $r) {
            $ada[$this->kunci($r->pasien_id, $this->tanggal($r->tanggal), $this->waktu($r->created_at))] = $r->id;
        }

        return $ada;
    }

    private function tanggal($v): string
    {
        return $v === null ? '' : date('Y-m-d', strtotime((string) $v));
    }

    private function waktu($v): string
    {
        return $v === null ? '' : date('Y-m-d H:i:s', strtotime((string) $v));
    }

    private function tampilkanHasil(): void
    {
        $baris = [];
        foreach ($this->ringkasan as $nama => [$lokal, $ada, $tambah, $lewat]) {
            $baris[] = [$nama, $lokal, $ada, $tambah, $lewat];
        }
        $this->table(['Data', 'Di lokal', 'Sudah ada di Supabase', 'Ditambahkan', 'Dilewati'], $baris);

        if (! $this->tidakKetemu) {
            $this->info('Semua rujukan master data (golongan, bahan, waktu makan, edukasi, diagnosis, diet) ketemu padanannya di Supabase.');

            return;
        }

        $namaJenis = [
            'golongan' => 'Golongan', 'waktu' => 'Waktu makan', 'bahan' => 'Bahan', 'edukasi' => 'Edukasi',
            'kategori' => 'Kategori diagnosis gizi', 'modifikasi' => 'Modifikasi diet',
        ];
        $this->warn('Master data lokal berikut TIDAK ADA padanannya (nama berbeda/tidak ada) di Supabase,');
        $this->warn('jadi rujukannya dibuang dari data yang disalin:');
        foreach ($this->tidakKetemu as $jenis => $daftar) {
            $this->line('  '.($namaJenis[$jenis] ?? $jenis).' ('.count($daftar).'):');
            foreach ($daftar as $id => $info) {
                $this->line("    - #{$id} ".mb_strimwidth($info['label'], 0, 90, '…').'  [dipakai di: '.implode(', ', array_keys($info['dipakai'])).']');
            }
        }
    }
}
