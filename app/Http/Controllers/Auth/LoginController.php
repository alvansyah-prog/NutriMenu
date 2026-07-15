<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SessionSwitchRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Sesi dianggap "masih aktif" kalau ada aktivitas dalam N menit terakhir.
     */
    protected const SESI_AKTIF_MENIT = 3;

    /**
     * Batas waktu PC lama merespons permintaan pindah sesi sebelum otomatis diizinkan.
     */
    protected const TIMEOUT_DETIK = 30;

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

        $adaSesiAktif = DB::table('sessions')
            ->where('user_id', $user->id)
            ->where('last_activity', '>=', now()->subMinutes(self::SESI_AKTIF_MENIT)->getTimestamp())
            ->exists();

        if ($adaSesiAktif) {
            $switchRequest = SessionSwitchRequest::create([
                'user_id' => $user->id,
                'token' => Str::random(40),
                'status' => 'pending',
                'requested_at' => now(),
            ]);

            return redirect()->route('login')->with('pendingSwitch', [
                'token' => $switchRequest->token,
                'statusUrl' => route('login.switch.status', $switchRequest->token),
            ]);
        }

        Auth::loginUsingId($user->id, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Dipoll oleh PC yang sedang menunggu (belum login) tiap beberapa detik untuk
     * cek apakah permintaan pindah sesinya sudah diizinkan/ditolak oleh PC lama.
     */
    public function switchStatus(Request $request, string $token): JsonResponse
    {
        $switchRequest = SessionSwitchRequest::where('token', $token)->firstOrFail();

        if ($switchRequest->status === 'pending'
            && now()->diffInSeconds($switchRequest->requested_at) >= self::TIMEOUT_DETIK) {
            $switchRequest->update(['status' => 'approved', 'resolved_at' => now()]);
        }

        if ($switchRequest->status === 'approved') {
            Auth::loginUsingId($switchRequest->user_id);
            $request->session()->regenerate();

            // Tandai sesi ini sebagai "pemenang" supaya polling check()-nya sendiri
            // nanti tidak ikut menganggap baris approved ini sebagai perintah logout untuk dirinya.
            $switchRequest->update(['winner_session_id' => $request->session()->getId()]);

            return response()->json(['status' => 'approved', 'redirect' => route('dashboard')]);
        }

        if ($switchRequest->status === 'denied') {
            return response()->json(['status' => 'denied']);
        }

        return response()->json(['status' => 'pending']);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
