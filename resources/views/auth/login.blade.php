<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Café De'Homebase</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: linear-gradient(120deg, rgba(20, 14, 11, 0.92) 35%, rgba(20, 14, 11, 0.55) 100%),
                        url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1600&q=80') center / cover no-repeat;
            color: #f5ebe0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .login-box {
            width: 100%;
            max-width: 420px;
            background: rgba(30, 21, 17, 0.88);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(245, 235, 224, 0.14);
            border-radius: 24px;
            padding: 38px 32px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
        }
        .eyebrow {
            font-size: 11px;
            letter-spacing: 2.5px;
            color: #c59d5f;
            font-weight: 700;
            text-transform: uppercase;
            display: block;
            margin-bottom: 8px;
        }
        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            margin-bottom: 8px;
        }
        .sub {
            font-size: 13.5px;
            color: #b8a99a;
            margin-bottom: 26px;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #c59d5f;
            margin-bottom: 6px;
        }
        input {
            width: 100%;
            padding: 12px 14px;
            background: #140e0b;
            border: 1px solid rgba(245, 235, 224, 0.15);
            border-radius: 12px;
            color: #f5ebe0;
            font-size: 14px;
            margin-bottom: 18px;
        }
        input:focus { outline: none; border-color: #c59d5f; }
        button {
            width: 100%;
            padding: 13px;
            background: #8b5e3c;
            color: #f5ebe0;
            border: 1px solid rgba(245, 235, 224, 0.2);
            border-radius: 999px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.25s ease;
        }
        button:hover { background: #a16f49; }
        .error-box {
            background: rgba(217, 67, 67, 0.2);
            border: 1px solid rgba(217, 67, 67, 0.4);
            color: #ff9494;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <span class="eyebrow">PREMIUM COFFEE EXPERIENCE</span>
        <h1>Café De’Homebase</h1>
        <p class="sub">Sweet Moments Start Here. Silakan masuk menggunakan akun Owner atau Kasir.</p>

        @if (session('error'))
            <div class="error-box">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="error-box">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <label>Username</label>
            <input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan username..." required autofocus>

            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>

            <button type="submit">Masuk ke Sistem →</button>
        </form>
    </div>
</body>
</html>
