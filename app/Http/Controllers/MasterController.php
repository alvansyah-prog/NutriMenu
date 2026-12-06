<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Edukasi;
use App\Models\Golongan;
use App\Models\ModifikasiDiet;
use App\Models\TkpiMakanan;
use App\Models\WaktuMakan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class MasterController extends Controller
{
    protected function config(string $slug): array
    {
        $config = config("nutrimenu.master.{$slug}");

        if (!$config) {
            throw new NotFoundHttpException("Master data '{$slug}' tidak ditemukan.");
        }

        return $config;
    }

    public function index(string $slug): View
    {
        $config = $this->config($slug);

        $query = $config['model']::query();

        if (!empty($config['with'])) {
            $query->with($config['with']);
        }

        $items = $query->orderBy($config['order_by'] ?? 'id')->get();

        $options = $this->resolveOptionsAll($config['fields']);

        return view('master.index', [
            'slug' => $slug,
            'config' => $config,
            'items' => $items,
            'options' => $options,
        ]);
    }

    public function store(Request $request, string $slug): RedirectResponse
    {
        $config = $this->config($slug);
        $data = $this->validated($request, $config);

        $config['model']::create($data);

        return back()->with('success', "{$config['label']} berhasil ditambahkan.");
    }

    public function update(Request $request, string $slug, int $id): RedirectResponse
    {
        $config = $this->config($slug);
        $data = $this->validated($request, $config);

        $item = $config['model']::findOrFail($id);
        $item->update($data);

        return back()->with('success', "{$config['label']} berhasil diperbarui.");
    }

    public function destroy(string $slug, int $id): RedirectResponse
    {
        $config = $this->config($slug);
        $item = $config['model']::findOrFail($id);
        $item->delete();

        return back()->with('success', "{$config['label']} berhasil dihapus.");
    }

    public function toggle(string $slug, int $id): RedirectResponse
    {
        $config = $this->config($slug);
        $item = $config['model']::findOrFail($id);
        $item->update(['aktif' => !$item->aktif]);

        return back()->with('success', 'Status aktif diperbarui.');
    }

    public function reorder(Request $request, string $slug): RedirectResponse
    {
        $config = $this->config($slug);
        $request->validate([
            'id' => ['required', 'integer'],
            'direction' => ['required', 'in:up,down'],
        ]);

        $model = $config['model'];
        $current = $model::findOrFail($request->integer('id'));

        $neighbor = $request->input('direction') === 'up'
            ? $model::where('urutan', '<', $current->urutan)->orderByDesc('urutan')->first()
            : $model::where('urutan', '>', $current->urutan)->orderBy('urutan')->first();

        if ($neighbor) {
            [$a, $b] = [$current->urutan, $neighbor->urutan];
            $current->update(['urutan' => $b]);
            $neighbor->update(['urutan' => $a]);
        }

        return back();
    }

    protected function validated(Request $request, array $config): array
    {
        $rules = [];

        foreach ($config['fields'] as $field) {
            $rules[$field['key']] = $this->rulesFor($field);
        }

        $validated = $request->validate($rules);

        foreach ($config['fields'] as $field) {
            $key = $field['key'];

            if ($field['type'] === 'multiselect') {
                $values = $request->input($key, []);
                $validated[$key] = empty($values) ? null : array_map('intval', $values);
            }

            // Catatan: middleware ConvertEmptyStringsToNull sudah mengubah input
            // kosong jadi null sebelum sampai sini, jadi cek pakai blank(),
            // BUKAN === '' (yang tidak akan pernah cocok).
            if ($field['type'] === 'select_nullable' && blank($request->input($key))) {
                $validated[$key] = null;
            }

            if (array_key_exists('default', $field) && blank($validated[$key] ?? null)) {
                $validated[$key] = $field['default'];
            }
        }

        $validated['aktif'] = $request->boolean('aktif');

        return $validated;
    }

    protected function rulesFor(array $field): array
    {
        $rules = [];
        $rules[] = ($field['required'] ?? false) ? 'required' : 'nullable';

        if (!empty($field['options']) && in_array($field['type'], ['select', 'select_nullable'])) {
            // Opsi statis (bukan lookup relasi DB) — nilainya string tetap, mis. enum.
            $rules[] = 'in:' . implode(',', array_column($field['options'], 'value'));

            return $rules;
        }

        $rules[] = match ($field['type']) {
            'number' => 'numeric',
            'select', 'select_nullable' => 'integer',
            'multiselect' => 'array',
            default => 'string',
        };

        return $rules;
    }

    protected function resolveOptionsAll(array $fields): array
    {
        $options = [];

        foreach ($fields as $field) {
            if (in_array($field['type'], ['select', 'select_nullable', 'multiselect', 'datalist'])) {
                $options[$field['key']] = $this->resolveOptions($field);
            }
        }

        return $options;
    }

    protected function resolveOptions(array $field): array
    {
        if (!empty($field['options'])) {
            return $field['options'];
        }

        return match ($field['key']) {
            'golongan_id' => Golongan::query()->orderBy('urutan')->get()
                ->map(fn ($g) => ['value' => $g->id, 'label' => $g->nama_lengkap])->all(),
            'bahan_id' => Bahan::query()->where('aktif', true)->with('golongan')->orderBy('urutan')->get()
                ->map(fn ($b) => ['value' => $b->id, 'label' => $b->nama.($b->golongan ? ' — '.$b->golongan->nama_lengkap : '')])->all(),
            'waktu_makan_id', 'waktu_ids' => WaktuMakan::query()->orderBy('urutan')->get()
                ->map(fn ($w) => ['value' => $w->id, 'label' => $w->nama])->all(),
            'tkpi_makanan_id' => TkpiMakanan::query()->where('aktif', true)->orderBy('nama')->get()
                ->map(fn ($t) => ['value' => $t->id, 'label' => $t->kode.' — '.$t->nama])->all(),
            'modifikasi_diet_larangan_ids' => ModifikasiDiet::query()->where('aktif', true)->orderBy('urutan')->get()
                ->map(fn ($m) => ['value' => $m->id, 'label' => $m->nama])->all(),
            'kelompok' => Edukasi::query()->select('kelompok')->distinct()->orderBy('kelompok')
                ->pluck('kelompok')->all(),
            default => [],
        };
    }
}
