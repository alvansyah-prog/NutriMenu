<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — NutriMenu</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e7a4f, #155c3b);
        }
        .login-card {
            background: #fff;
            width: 100%;
            max-width: 380px;
            border-radius: 14px;
            padding: 34px 30px;
            box-shadow: 0 20px 50px rgba(0,0,0,.25);
        }
        .logo { text-align: center; margin-bottom: 6px; font-size: 34px; }
        .brand { text-align: center; font-size: 21px; font-weight: 700; color: #155c3b; margin-bottom: 4px; }
        .subtitle { text-align: center; font-size: 13px; color: #6b7a75; margin-bottom: 24px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #223a30; }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #dfe7e3;
            border-radius: 7px;
            font-size: 14px;
            font-family: inherit;
        }
        input:focus { outline: none; border-color: #1e7a4f; box-shadow: 0 0 0 3px #e8f4ee; }
        .btn-submit {
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 7px;
            background: #1e7a4f;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
        }
        .btn-submit:hover { background: #155c3b; }
        .error-box { background: #fdecea; color: #c0392b; border: 1px solid #f3c6c1; padding: 10px 14px; border-radius: 7px; font-size: 13px; margin-bottom: 16px; }
        .remember-row { display: flex; align-items: center; gap: 8px; margin-bottom: 16px; font-size: 13.5px; color: #223a30; }

        .waiting-spinner {
            width: 36px; height: 36px;
            border: 4px solid #e8f4ee;
            border-top-color: #1e7a4f;
            border-radius: 50%;
            margin: 10px auto 18px;
            animation: spin 0.9s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .waiting-text { text-align: center; font-size: 14px; color: #223a30; margin: 0 0 6px; }
        .waiting-hint { text-align: center; font-size: 12.5px; color: #6b7a75; margin: 0; }
    </style>
</head>
<body>
    <div class="login-card" id="loginCard" style="{{ session('pendingSwitch') ? 'display:none;' : '' }}">
        <div class="logo">🥗</div>
        <div class="brand">NutriMenu</div>
        <div class="subtitle">Perencanaan Menu Gizi Pasien</div>

        @if ($errors->any())
            <div class="error-box">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus autocapitalize="off" autocorrect="off">
            </div>
            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="remember-row">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="margin:0;font-weight:400;">Ingat saya</label>
            </div>
            <button type="submit" class="btn-submit">Masuk</button>
        </form>
    </div>

    <div class="login-card" id="waitingCard" style="{{ session('pendingSwitch') ? '' : 'display:none;' }}">
        <div class="logo">🥗</div>
        <div class="brand">NutriMenu</div>
        <div class="waiting-spinner"></div>
        <p class="waiting-text">Menunggu konfirmasi dari perangkat lain yang sedang aktif...</p>
        <p class="waiting-hint">Otomatis lanjut dalam maksimal 30 detik kalau tidak direspons.</p>
    </div>

    @if (session('pendingSwitch'))
        <script>
            (function () {
                const statusUrl = @json(session('pendingSwitch')['statusUrl']);

                function poll() {
                    fetch(statusUrl, { headers: { 'Accept': 'application/json' } })
                        .then(res => res.json())
                        .then(data => {
                            if (data.status === 'approved') {
                                window.location = data.redirect;
                            } else if (data.status === 'denied') {
                                document.getElementById('waitingCard').innerHTML = `
                                    <div class="logo">🥗</div>
                                    <div class="brand">NutriMenu</div>
                                    <div class="error-box">Login ditolak dari perangkat lain. Coba lagi.</div>
                                    <button class="btn-submit" onclick="location.href='{{ route('login') }}'">Coba Lagi</button>
                                `;
                            } else {
                                setTimeout(poll, 5000);
                            }
                        })
                        .catch(() => setTimeout(poll, 5000));
                }

                poll();
            })();
        </script>
    @endif
</body>
</html>
