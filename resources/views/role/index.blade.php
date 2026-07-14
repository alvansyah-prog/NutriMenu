@extends('layouts.app')

@section('title', 'Kelola Role')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div class="card-title" style="margin:0;">Kelola Role</div>
            <button class="btn" onclick="openRoleModal()">+ Tambah Role</button>
        </div>
        <div class="form-hint" style="margin-bottom:14px;">
            Atur menu mana saja yang boleh diakses tiap role. Role "Admin" bawaan selalu punya akses penuh dan tidak bisa diubah/dihapus.
        </div>

        <table class="tbl">
            <thead>
                <tr>
                    <th>Nama Role</th>
                    <th>Akses</th>
                    <th style="width:90px;">Jumlah User</th>
                    <th style="width:200px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($roles as $role)
                    <tr>
                        <td>
                            {{ $role->nama }}
                            @if ($role->is_protected)
                                <span class="badge badge-green">Bawaan</span>
                            @endif
                        </td>
                        <td>
                            @foreach ($modules as $key => $label)
                                @if ($role->permissions[$key] ?? false)
                                    <span class="badge badge-gray" style="margin:2px;">{{ $label }}</span>
                                @endif
                            @endforeach
                        </td>
                        <td>{{ $role->users_count }}</td>
                        <td>
                            @if (!$role->is_protected)
                                <button class="btn btn-outline btn-sm" onclick="openRoleModal({{ \Illuminate\Support\Js::from($role) }})">Ubah</button>
                                <form method="POST" action="{{ route('role.destroy', $role) }}" style="display:inline;" onsubmit="return confirm('Hapus role {{ $role->nama }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @else
                                <span class="form-hint">Tidak bisa diubah</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="modal-overlay" id="roleModal">
        <div class="modal-box">
            <h2 id="roleModalTitle">Tambah Role</h2>
            <form method="POST" id="roleForm" action="{{ route('role.store') }}">
                @csrf
                <input type="hidden" name="_method" id="roleMethod" value="POST">

                <div class="form-group">
                    <label>Nama Role</label>
                    <input type="text" class="form-control" name="nama" id="r_nama" placeholder="mis. Resepsionis" required>
                </div>

                <div class="form-group">
                    <label>Menu yang Boleh Diakses</label>
                    @foreach ($modules as $key => $label)
                        <label class="checkbox-row" style="font-weight:400;font-size:14px;margin-bottom:8px;">
                            <input type="checkbox" name="permissions[{{ $key }}]" class="r-perm-input" data-key="{{ $key }}" value="1">
                            {{ $label }}
                        </label>
                    @endforeach
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeRoleModal()">Batal</button>
                    <button type="submit" class="btn">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const ROLE_STORE_URL = @json(route('role.store'));
        const ROLE_UPDATE_URL_BASE = @json(route('role.index'));

        function openRoleModal(item) {
            const form = document.getElementById('roleForm');
            form.reset();
            document.querySelectorAll('.r-perm-input').forEach(el => el.checked = false);

            if (item && item.id) {
                document.getElementById('roleModalTitle').textContent = 'Ubah Role';
                form.action = ROLE_UPDATE_URL_BASE + '/' + item.id;
                document.getElementById('roleMethod').value = 'PATCH';
                document.getElementById('r_nama').value = item.nama ?? '';

                const perms = item.permissions || {};
                document.querySelectorAll('.r-perm-input').forEach(el => {
                    el.checked = !!perms[el.dataset.key];
                });
            } else {
                document.getElementById('roleModalTitle').textContent = 'Tambah Role';
                form.action = ROLE_STORE_URL;
                document.getElementById('roleMethod').value = 'POST';
            }

            document.getElementById('roleModal').classList.add('show');
        }

        function closeRoleModal() {
            document.getElementById('roleModal').classList.remove('show');
        }

        document.getElementById('roleModal').addEventListener('click', function (e) {
            if (e.target === this) closeRoleModal();
        });
    </script>
@endsection
