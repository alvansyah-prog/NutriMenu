<?php

namespace App\Http\Controllers;

use App\Models\SessionSwitchRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionSwitchController extends Controller
{
    protected const TIMEOUT_DETIK = 30;

    /**
     * Dipoll tiap beberapa detik oleh sesi yang sedang aktif (lewat layout) untuk
     * cek apakah ada permintaan login dari perangkat lain yang perlu dikonfirmasi,
     * atau apakah sesi ini sudah waktunya logout (disetujui / timeout).
     */
    public function check(Request $request): JsonResponse
    {
        $switchRequest = SessionSwitchRequest::where('user_id', $request->user()->id)
            ->latest()
            ->first();

        if (!$switchRequest) {
            return response()->json(['action' => 'none']);
        }

        if ($switchRequest->status === 'pending'
            && now()->diffInSeconds($switchRequest->requested_at) >= self::TIMEOUT_DETIK) {
            $switchRequest->update(['status' => 'approved', 'resolved_at' => now()]);
        }

        if ($switchRequest->status === 'pending') {
            return response()->json(['action' => 'confirm', 'request_id' => $switchRequest->id]);
        }

        if ($switchRequest->status === 'approved') {
            $this->logoutSesiIni($request);

            return response()->json(['action' => 'logged_out']);
        }

        return response()->json(['action' => 'none']);
    }

    public function respond(Request $request, SessionSwitchRequest $switchRequest): JsonResponse
    {
        abort_unless($switchRequest->user_id === $request->user()->id, 403);

        if ($switchRequest->status !== 'pending') {
            return response()->json(['status' => $switchRequest->status]);
        }

        $data = $request->validate(['approve' => ['required', 'boolean']]);

        $switchRequest->update([
            'status' => $data['approve'] ? 'approved' : 'denied',
            'resolved_at' => now(),
        ]);

        if ($data['approve']) {
            $this->logoutSesiIni($request);
        }

        return response()->json(['status' => $switchRequest->status]);
    }

    protected function logoutSesiIni(Request $request): void
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
