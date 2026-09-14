@extends('layouts.app')

@section('title', $config['label'])

@section('content')
    <div class="card">
        <div class="toolbar">
            <div class="card-title" style="margin:0;">Daftar {{ $config['label'] }}</div>
            <button class="btn" onclick="openMasterModal()">+ Tambah {{ $config['label'] }}</button>
        </div>

        @if ($items->isEmpty())
            <div class="empty-state">Belum ada data {{ strtolower($config['label']) }}.</div>
        @else
            <input type="text" class="form-control table-search" placeholder="Cari {{ strtolower($config['label']) }}..." oninput="filterTableRows(this, '#masterTable')">
            <table class="tbl" id="masterTable">
                <thead>
                    <tr>
                        <th style="width:70px;">Urutan</th>
                        @foreach ($config['columns'] as $col)
                            <th>{{ \Illuminate\Support\Str::of($col)->replace('_', ' ')->title() }}</th>
                        @endforeach
                        <th style="width:70px;">Aktif</th>
                        <th style="width:200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>
                                <form method="POST" action="{{ route('master.reorder', $slug) }}" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $item->id }}">
                                    <input type="hidden" name="direction" value="up">
                                    <button type="submit" class="btn btn-outline btn-sm" title="Naik">↑</button>
                                </form>
                                <form method="POST" action="{{ route('master.reorder', $slug) }}" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $item->id }}">
                                    <input type="hidden" name="direction" value="down">
                                    <button type="submit" class="btn btn-outline btn-sm" title="Turun">↓</button>
                                </form>
                            </td>
                            @foreach ($config['columns'] as $col)
                                <td>
                                    @php $val = null; @endphp
                                    @switch($col)
                                        @case('sub')
                                            {{ $item->sub ?? '-' }}
                                            @break
                                        @case('energi')
                                        @case('protein')
                                        @case('lemak')
                                        @case('karbo')
                                            {{ number_format($item->$col, 1) }}
                                            @break
                                        @case('golongan')
                                            {{ $item->golongan->nama_lengkap ?? '-' }}
                                            @break
                                        @case('gram')
                                            {{ $item->gram !== null ? number_format($item->gram, 1).' g' : '-' }}
                                            @break
                                        @case('urt')
                                            {{ $item->urt_jumlah !== null ? rtrim(rtrim(number_format($item->urt_jumlah, 2), '0'), '.').' '.$item->urt_satuan : '-' }}
                                            @break
                                        @case('natrium_mg')
                                        @case('kalium_mg')
                                        @case('kolesterol_mg')
                                            {{ $item->$col !== null ? number_format($item->$col, 1).' mg' : '-' }}
                                            @break
                                        @case('persen_default')
                                            {{ number_format($item->persen_default, 2) }}%
                                            @break
                                        @case('tipe')
                                            <span class="badge {{ $item->tipe === 'selingan' ? 'badge-gray' : 'badge-green' }}">{{ $item->tipe === 'selingan' ? 'Selingan' : 'Makan Utama' }}</span>
                                            @break
                                        @case('keterangan')
                                            {{ $item->keterangan ?? '-' }}
                                            @break
                                        @case('kelompok')
                                            <span class="badge badge-green">{{ $item->kelompok }}</span>
                                            @break
                                        @case('teks')
                                            {{ \Illuminate\Support\Str::limit($item->teks, 90) }}
                                            @break
                                        @case('waktu_makan')
                                            {{ $item->waktuMakan->nama ?? 'Semua waktu makan' }}
                                            @break
                                        @case('bahan')
                                            {{ $item->bahan->nama ?? '-' }}
                                            @if ($item->bahan?->golongan)
                                                <span class="form-hint">({{ $item->bahan->golongan->nama_lengkap }})</span>
                                            @endif
                                            @break
                                        @case('basis_bb')
                                            {{ ['aktual' => 'BB Aktual', 'ideal' => 'BB Ideal', 'adjusted' => 'BB Adjusted'][$item->basis_bb] ?? $item->basis_bb }}
                                            @break
                                        @case('protein_min')
                                        @case('protein_max')
                                            {{ $item->$col !== null ? number_format($item->$col, 2) : '-' }}
                                            @break
                                        @case('lemak_persen_min')
                                        @case('lemak_persen_max')
                                            {{ $item->$col !== null ? number_format($item->$col, 0).'%' : '-' }}
                                            @break
                                        @case('lemak_persen')
                                            {{ $item->lemak_persen_min !== null ? (($item->lemak_persen_max !== null && $item->lemak_persen_max != $item->lemak_persen_min) ? number_format($item->lemak_persen_min, 0).'–'.number_format($item->lemak_persen_max, 0).'%' : number_format($item->lemak_persen_min, 0).'%') : '-' }}
                                            @break
                                        @case('nilai')
                                            {{ number_format($item->nilai, 2) }}
                                            @break
                                        @case('tkpi_gizi')
                                            @php
                                                $tkpi = $item->tkpiMakanan;
                                                $mikro = $tkpi ? collect([
                                                    'Kalsium' => $tkpi->kalsium_mg !== null ? number_format($tkpi->kalsium_mg, 1).' mg' : null,
                                                    'Fosfor' => $tkpi->fosfor_mg !== null ? number_format($tkpi->fosfor_mg, 1).' mg' : null,
                                                    'Besi' => $tkpi->besi_mg !== null ? number_format($tkpi->besi_mg, 1).' mg' : null,
                                                    'Tembaga' => $tkpi->tembaga_mg !== null ? number_format($tkpi->tembaga_mg, 2).' mg' : null,
                                                    'Seng' => $tkpi->seng_mg !== null ? number_format($tkpi->seng_mg, 1).' mg' : null,
                                                    'Retinol' => $tkpi->retinol_mcg !== null ? number_format($tkpi->retinol_mcg, 1).' mcg' : null,
                                                    'Betakaroten' => $tkpi->betakaroten_mcg !== null ? number_format($tkpi->betakaroten_mcg, 1).' mcg' : null,
                                                    'Tiamin (B1)' => $tkpi->tiamin_mg !== null ? number_format($tkpi->tiamin_mg, 2).' mg' : null,
                                                    'Riboflavin (B2)' => $tkpi->riboflavin_mg !== null ? number_format($tkpi->riboflavin_mg, 2).' mg' : null,
                                                    'Niasin' => $tkpi->niasin_mg !== null ? number_format($tkpi->niasin_mg, 1).' mg' : null,
                                                    'Vitamin C' => $tkpi->vitamin_c_mg !== null ? number_format($tkpi->vitamin_c_mg, 1).' mg' : null,
                                                ])->filter() : collect();
                                            @endphp
                                            @if (!$tkpi)
                                                <span class="form-hint">Belum dikaitkan</span>
                                            @elseif ($mikro->isEmpty())
                                                <span class="form-hint">{{ $tkpi->nama }} (data vitamin/mineral belum diisi di TKPI)</span>
                                            @else
                                                <div style="font-size:12px;max-width:280px;">
                                                    <div class="form-hint" style="margin-bottom:2px;">{{ $tkpi->nama }} — per 100g:</div>
                                                    {{ $mikro->map(fn ($v, $k) => "{$k} {$v}")->implode(', ') }}
                                                </div>
                                            @endif
                                            @break
                                        @default
                                            {{ $item->$col }}
                                    @endswitch
                                </td>
                            @endforeach
                            <td>
                                <form method="POST" action="{{ route('master.toggle', [$slug, $item->id]) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="badge {{ $item->aktif ? 'badge-green' : 'badge-gray' }}" style="border:none;cursor:pointer;">
                                        {{ $item->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <button class="btn btn-outline btn-sm" onclick="openMasterModal({{ \Illuminate\Support\Js::from($item) }})">Ubah</button>
                                <form method="POST" action="{{ route('master.destroy', [$slug, $item->id]) }}" style="display:inline;" onsubmit="return confirm('Hapus {{ $config['label'] }} ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="modal-overlay" id="masterModal">
        <div class="modal-box">
            <h2 id="masterModalTitle">Tambah {{ $config['label'] }}</h2>
            <form method="POST" id="masterForm" action="{{ route('master.store', $slug) }}">
                @csrf
                <input type="hidden" name="_method" id="masterMethod" value="POST">

                @foreach ($config['fields'] as $field)
                    <div class="form-group">
                        <label>{{ $field['label'] }}</label>

                        @switch($field['type'])
                            @case('textarea')
                                <textarea class="form-control" name="{{ $field['key'] }}" id="field_{{ $field['key'] }}" rows="3" {{ ($field['required'] ?? false) ? 'required' : '' }}></textarea>
                                @break

                            @case('select')
                                <select class="form-control" name="{{ $field['key'] }}" id="field_{{ $field['key'] }}" {{ ($field['required'] ?? false) ? 'required' : '' }}>
                                    <option value="">-- pilih --</option>
                                    @foreach ($options[$field['key']] ?? [] as $opt)
                                        <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
                                    @endforeach
                                </select>
                                @break

                            @case('select_nullable')
                                <select class="form-control" name="{{ $field['key'] }}" id="field_{{ $field['key'] }}">
                                    <option value="">{{ $field['placeholder'] ?? '-- tidak ada --' }}</option>
                                    @foreach ($options[$field['key']] ?? [] as $opt)
                                        <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
                                    @endforeach
                                </select>
                                @break

                            @case('multiselect')
                                <div id="field_{{ $field['key'] }}" style="display:flex;flex-wrap:wrap;gap:10px;padding:8px 0;">
                                    @foreach ($options[$field['key']] ?? [] as $opt)
                                        <label class="checkbox-row" style="font-weight:400;font-size:13.5px;">
                                            <input type="checkbox" name="{{ $field['key'] }}[]" value="{{ $opt['value'] }}">
                                            {{ $opt['label'] }}
                                        </label>
                                    @endforeach
                                </div>
                                @break

                            @case('datalist')
                                <input type="text" class="form-control" list="datalist_{{ $field['key'] }}" name="{{ $field['key'] }}" id="field_{{ $field['key'] }}" placeholder="{{ $field['placeholder'] ?? '' }}" {{ ($field['required'] ?? false) ? 'required' : '' }}>
                                <datalist id="datalist_{{ $field['key'] }}">
                                    @foreach ($options[$field['key']] ?? [] as $opt)
                                        <option value="{{ $opt }}">
                                    @endforeach
                                </datalist>
                                @break

                            @case('number')
                                <input type="number" step="{{ $field['step'] ?? '1' }}" class="form-control" name="{{ $field['key'] }}" id="field_{{ $field['key'] }}" {{ ($field['required'] ?? false) ? 'required' : '' }}>
                                @break

                            @default
                                <input type="text" class="form-control" name="{{ $field['key'] }}" id="field_{{ $field['key'] }}" placeholder="{{ $field['placeholder'] ?? '' }}" {{ ($field['required'] ?? false) ? 'required' : '' }}>
                        @endswitch

                        @if (!empty($field['hint']))
                            <div class="form-hint">{{ $field['hint'] }}</div>
                        @endif
                    </div>
                @endforeach

                <div class="form-group checkbox-row">
                    <input type="checkbox" name="aktif" id="field_aktif" checked>
                    <label for="field_aktif" style="margin:0;">Aktif</label>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeMasterModal()">Batal</button>
                    <button type="submit" class="btn">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const MASTER_FIELDS = @json(collect($config['fields'])->pluck('type', 'key'));
        const STORE_URL = @json(route('master.store', $slug));
        const UPDATE_URL_BASE = @json(route('master.index', $slug));

        function openMasterModal(item) {
            const form = document.getElementById('masterForm');
            form.reset();
            document.querySelectorAll('#masterForm input[type=checkbox]').forEach(cb => cb.checked = false);

            if (item) {
                document.getElementById('masterModalTitle').textContent = 'Ubah {{ $config['label'] }}';
                form.action = UPDATE_URL_BASE + '/' + item.id;
                document.getElementById('masterMethod').value = 'PATCH';

                Object.keys(MASTER_FIELDS).forEach(key => {
                    const type = MASTER_FIELDS[key];
                    const val = item[key];

                    if (type === 'multiselect') {
                        const values = Array.isArray(val) ? val.map(String) : [];
                        document.querySelectorAll(`#field_${key} input[type=checkbox]`).forEach(cb => {
                            cb.checked = values.includes(cb.value);
                        });
                    } else {
                        const el = document.getElementById('field_' + key);
                        if (el) el.value = (val === null || val === undefined) ? '' : val;
                    }
                });

                document.getElementById('field_aktif').checked = !!item.aktif;
            } else {
                document.getElementById('masterModalTitle').textContent = 'Tambah {{ $config['label'] }}';
                form.action = STORE_URL;
                document.getElementById('masterMethod').value = 'POST';
                document.getElementById('field_aktif').checked = true;
            }

            document.getElementById('masterModal').classList.add('show');
        }

        function closeMasterModal() {
            document.getElementById('masterModal').classList.remove('show');
        }

        document.getElementById('masterModal').addEventListener('click', function (e) {
            if (e.target === this) closeMasterModal();
        });
    </script>
@endsection
