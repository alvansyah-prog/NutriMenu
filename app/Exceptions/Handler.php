<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        // Sesi kadaluarsa/token tidak cocok (mis. sesi ditendang akun yang sama
        // login di tempat lain) — arahkan ke login dengan pesan yang jelas,
        // alih-alih halaman "Page Expired" polos. Request AJAX/JSON tetap
        // dibiarkan lewat penanganan 419 bawaan agar JS pemanggilnya yang urus.
        // Catatan: base Handler::prepareException() sudah mengonversi
        // TokenMismatchException jadi HttpException(419, ...) sebelum callback
        // renderable dicek, makanya di sini type-hint-nya HttpException + cek status code.
        // Pesannya dikirim lewat query string (bukan session flash) karena
        // StartSession::saveSession()/addCookieToResponse() ikut ter-skip saat
        // exception dilempar di tengah pipeline — flash data akan hilang begitu saja.
        $this->renderable(function (HttpException $e, $request) {
            if ($e->getStatusCode() === 419 && !$request->expectsJson()) {
                return redirect()->route('login', ['expired' => 1]);
            }
        });

        $this->reportable(function (Throwable $e) {
            //
        });
    }
}
