<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends Controller
{
    /**
     * Daftar modul yang bisa diatur hak aksesnya per role.
     */
    public const MODULES = [
        'pasien' => 'Pasien',
        'perencanaan' => 'Perencanaan Menu & Riwayat',
        'food-recall' => 'Food Recall 24 Jam',
        'master-data' => 'Master Data',
        'pengaturan' => 'Pengaturan',
    ];

    public function index(): View
    {
        $roles = Role::withCount('users')->orderBy('urutan')->get();

        return view('role.index', [
            'roles' => $roles,
            'modules' => self::MODULES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        Role::create($data);

        return back()->with('success', 'Role berhasil ditambahkan.');
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        if ($role->is_protected) {
            return back()->with('error', 'Role bawaan Admin tidak bisa diubah.');
        }

        $data = $this->validated($request, $role);

        $role->update($data);

        return back()->with('success', 'Role berhasil diperbarui.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->is_protected) {
            return back()->with('error', 'Role bawaan Admin tidak bisa dihapus.');
        }

        if ($role->users()->count() > 0) {
            return back()->with('error', 'Masih ada user yang memakai role ini — pindahkan usernya dulu.');
        }

        $role->delete();

        return back()->with('success', 'Role berhasil dihapus.');
    }

    protected function validated(Request $request, ?Role $role = null): array
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:roles,nama' . ($role ? ',' . $role->id : '')],
        ]);

        $permissions = [];
        foreach (array_keys(self::MODULES) as $key) {
            $permissions[$key] = $request->boolean("permissions.{$key}");
        }

        return [
            'nama' => $validated['nama'],
            'permissions' => $permissions,
        ];
    }
}
