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
    </style>
</head>
<body>
    <div class="login-card" id="loginCard">
        <div class="logo">🥗</div>
        <div class="brand">NutriMenu</div>
        <div class="subtitle">Perencanaan Menu Gizi Pasien</div>

        @if (session('error'))
            <div class="error-box">{{ session('error') }}</div>
        @elseif (request('expired'))
            <div class="error-box">Sesi Anda sudah berakhir. Silakan login kembali.</div>
        @endif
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
</body>
</html>
