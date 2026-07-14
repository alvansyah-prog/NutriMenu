<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()->with('role')->orderBy('name')->get();
        $roles = Role::query()->orderBy('urutan')->get();

        return view('pengguna.index', compact('users', 'roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ]);

        User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
            'role_id' => $data['role_id'],
            'aktif' => true,
        ]);

        return back()->with('success', 'User berhasil ditambahkan.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ]);

        $newRole = Role::findOrFail($data['role_id']);

        if ($user->id === $request->user()->id && $user->isAdmin() && !$newRole->is_protected) {
            return back()->with('error', 'Tidak bisa mengubah role akun sendiri menjadi bukan Admin.');
        }

        $user->update($data);

        return back()->with('success', 'User berhasil diperbarui.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', "Password {$user->name} berhasil direset.");
    }

    public function toggle(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Tidak bisa menonaktifkan akun sendiri.');
        }

        if ($user->aktif && $this->isSatuSatunyaAdminAktif($user)) {
            return back()->with('error', 'Tidak bisa menonaktifkan — ini satu-satunya Admin aktif.');
        }

        $user->update(['aktif' => !$user->aktif]);

        return back()->with('success', 'Status aktif diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        if ($this->isSatuSatunyaAdminAktif($user)) {
            return back()->with('error', 'Tidak bisa menghapus — ini satu-satunya Admin aktif.');
        }

        $user->delete();

        return back()->with('success', 'User berhasil dihapus.');
    }

    protected function isSatuSatunyaAdminAktif(User $user): bool
    {
        if (!$user->isAdmin()) {
            return false;
        }

        return User::whereHas('role', fn ($q) => $q->where('is_protected', true))
            ->where('aktif', true)
            ->count() <= 1;
    }
}
