@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div class="card-title" style="margin:0;">Kelola User</div>
            <button class="btn" onclick="openUserModal()">+ Tambah User</button>
        </div>

        <table class="tbl">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th style="width:70px;">Aktif</th>
                    <th style="width:280px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->username }}</td>
                        <td>
                            <span class="badge {{ $user->isAdmin() ? 'badge-green' : 'badge-gray' }}">
                                {{ $user->role->nama ?? '-' }}
                            </span>
                        </td>
                        <td>
                            @if ($user->id === auth()->id())
                                <span class="badge badge-green">Aktif</span>
                            @else
                                <form method="POST" action="{{ route('pengguna.toggle', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="badge {{ $user->aktif ? 'badge-green' : 'badge-gray' }}" style="border:none;cursor:pointer;">
                                        {{ $user->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-outline btn-sm" onclick="openUserModal({{ \Illuminate\Support\Js::from($user) }})">Ubah</button>
                            <button class="btn btn-outline btn-sm" onclick="openResetModal({{ $user->id }}, {{ \Illuminate\Support\Js::from($user->name) }})">Reset Password</button>
                            @if ($user->id !== auth()->id())
                                <form method="POST" action="{{ route('pengguna.destroy', $user) }}" style="display:inline;" onsubmit="return confirm('Hapus user {{ $user->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal Tambah/Ubah User -->
    <div class="modal-overlay" id="userModal">
        <div class="modal-box">
            <h2 id="userModalTitle">Tambah User</h2>
            <form method="POST" id="userForm" action="{{ route('pengguna.store') }}">
                @csrf
                <input type="hidden" name="_method" id="userMethod" value="POST">

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" class="form-control" name="name" id="u_name" required>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" class="form-control" name="username" id="u_username" autocapitalize="off" required>
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select class="form-control" name="role_id" id="u_role" required>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->nama }}</option>
                        @endforeach
                    </select>
                    <div class="form-hint">Hak akses tiap role diatur di menu <a href="{{ route('role.index') }}">Kelola Role</a>.</div>
                </div>

                <div id="u_password_wrap">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" class="form-control" name="password" id="u_password">
                        </div>
                        <div class="form-group">
                            <label>Konfirmasi Password</label>
                            <input type="password" class="form-control" name="password_confirmation" id="u_password_confirmation">
                        </div>
                    </div>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeUserModal()">Batal</button>
                    <button type="submit" class="btn">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Reset Password -->
    <div class="modal-overlay" id="resetModal">
        <div class="modal-box">
            <h2 id="resetModalTitle">Reset Password</h2>
            <form method="POST" id="resetForm">
                @csrf
                @method('PATCH')
                <div class="form-row">
                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" name="password_confirmation" required>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeResetModal()">Batal</button>
                    <button type="submit" class="btn">Reset</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const USER_STORE_URL = @json(route('pengguna.store'));
        const USER_UPDATE_URL_BASE = @json(route('pengguna.index'));

        function openUserModal(item) {
            const form = document.getElementById('userForm');
            form.reset();
            const passwordWrap = document.getElementById('u_password_wrap');
            const passwordInput = document.getElementById('u_password');
            const confirmInput = document.getElementById('u_password_confirmation');

            if (item && item.id) {
                document.getElementById('userModalTitle').textContent = 'Ubah User';
                form.action = USER_UPDATE_URL_BASE + '/' + item.id;
                document.getElementById('userMethod').value = 'PATCH';
                document.getElementById('u_name').value = item.name ?? '';
                document.getElementById('u_username').value = item.username ?? '';
                document.getElementById('u_role').value = item.role_id ?? '';
                passwordWrap.style.display = 'none';
                passwordInput.required = false;
                confirmInput.required = false;
            } else {
                document.getElementById('userModalTitle').textContent = 'Tambah User';
                form.action = USER_STORE_URL;
                document.getElementById('userMethod').value = 'POST';
                document.getElementById('u_role').selectedIndex = 0;
                passwordWrap.style.display = 'block';
                passwordInput.required = true;
                confirmInput.required = true;
            }

            document.getElementById('userModal').classList.add('show');
        }

        function closeUserModal() {
            document.getElementById('userModal').classList.remove('show');
        }

        document.getElementById('userModal').addEventListener('click', function (e) {
            if (e.target === this) closeUserModal();
        });

        function openResetModal(userId, userName) {
            document.getElementById('resetModalTitle').textContent = 'Reset Password — ' + userName;
            document.getElementById('resetForm').action = USER_UPDATE_URL_BASE + '/' + userId + '/reset-password';
            document.getElementById('resetForm').reset();
            document.getElementById('resetModal').classList.add('show');
        }

        function closeResetModal() {
            document.getElementById('resetModal').classList.remove('show');
        }

        document.getElementById('resetModal').addEventListener('click', function (e) {
            if (e.target === this) closeResetModal();
        });
    </script>
@endsection
