<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('username', $credentials['username'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau kata sandi salah.']);
        }

        if (!$user->aktif) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Akun tidak aktif. Hubungi admin.']);
        }

        // Satu akun cuma boleh punya satu sesi aktif — tendang diam-diam sesi lain
        // milik akun ini (device/browser lain akan otomatis diminta login ulang
        // begitu request berikutnya mereka tidak menemukan sesi ini lagi).
        DB::table('sessions')->where('user_id', $user->id)->delete();

        Auth::loginUsingId($user->id, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $sessionId = $request->session()->getId();

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Hapus langsung baris sesi ini dari DB (jangan cuma andalkan invalidate()).
        DB::table('sessions')->where('id', $sessionId)->delete();

        return redirect()->route('login');
    }
}
