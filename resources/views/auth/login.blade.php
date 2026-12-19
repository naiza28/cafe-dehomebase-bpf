<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login — Café De'Homebase</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            color: #faf3eb;
            background: linear-gradient(100deg, rgba(18, 12, 9, 0.72) 0%, rgba(18, 12, 9, 0.88) 55%, rgba(18, 12, 9, 0.96) 100%),
                url('{{ asset('images/login-bg.jpg') }}') center / cover no-repeat;
            display: flex;
            flex-direction: column;
        }

        .top-bar {
            padding: 24px 48px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: #faf3eb;
            text-decoration: none;
            font-weight: 700;
        }

        .brand span {
            color: #d4a359;
        }

        .back-link {
            font-size: 13px;
            color: #c9b5a0;
            text-decoration: none;
            border: 1px solid rgba(212, 163, 89, 0.4);
            padding: 8px 16px;
            border-radius: 999px;
            transition: 0.2s;
        }

        .back-link:hover {
            color: #faf3eb;
            border-color: #d4a359;
            background: rgba(212, 163, 89, 0.12);
        }

        .login-wrapper {
            flex: 1;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            align-items: center;
            gap: 48px;
            max-width: 1180px;
            width: 100%;
            margin: 0 auto;
            padding: 24px 48px 60px;
        }

        /* Kiri: Branding */
        .hero-side h1 {
            font-family: 'Playfair Display', serif;
            font-size: 52px;
            line-height: 1.12;
            margin-bottom: 16px;
            color: #faf3eb;
        }

        .eyebrow {
            display: inline-block;
            font-size: 12px;
            letter-spacing: 2.5px;
            color: #d4a359;
            font-weight: 700;
            margin-bottom: 14px;
            text-transform: uppercase;
        }

        .hero-side p {
            font-size: 15px;
            line-height: 1.7;
            color: #cbb8a5;
            max-width: 460px;
            margin-bottom: 28px;
        }

        .btn-outline {
            display: inline-block;
            padding: 12px 26px;
            border: 1.5px solid #faf3eb;
            border-radius: 999px;
            color: #faf3eb;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-outline:hover {
            background: #d4a359;
            border-color: #d4a359;
            color: #120c09;
        }

        /* Kanan: Form Login */
        .form-side {
            width: 100%;
            max-width: 400px;
            justify-self: end;
        }

        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            text-align: center;
            margin-bottom: 28px;
            color: #faf3eb;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 20px;
            border-radius: 999px;
            border: 1px solid rgba(250, 243, 235, 0.45);
            background: rgba(18, 12, 9, 0.55);
            color: #faf3eb;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        .form-group input::placeholder {
            color: #b8a390;
        }

        .form-group input:focus {
            border-color: #d4a359;
            box-shadow: 0 0 0 3px rgba(212, 163, 89, 0.18);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border-radius: 999px;
            border: none;
            background: #d4a359;
            /* Kuning cream / gold senada dengan dashboard */
            color: #120c09;
            /* Teks dark espresso agar kontras & jelas terbaca */
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            transition: transform 0.15s, background 0.2s, box-shadow 0.2s;
        }

        .btn-login:hover {
            background: #e2b974;
            /* Sedikit lebih terang saat kursor diarahkan */
            box-shadow: 0 6px 18px rgba(212, 163, 89, 0.28);
            transform: translateY(-1px);
        }

        .error-box {
            background: rgba(224, 82, 82, 0.18);
            border: 1px solid #e05252;
            color: #ffb3b3;
            font-size: 13px;
            padding: 10px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            text-align: center;
        }

        .form-note {
            text-align: center;
            font-size: 12.5px;
            color: #b8a390;
            margin-top: 16px;
        }

        @media (max-width: 860px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                text-align: center;
                padding: 24px;
            }

            .hero-side p {
                margin-left: auto;
                margin-right: auto;
            }

            .form-side {
                justify-self: center;
            }

            .top-bar {
                padding: 20px 24px;
            }
        }
    </style>
</head>

<body>

    <header class="top-bar">
        <a href="{{ url('/') }}" class="brand">Café De’<span>Homebase</span></a>
        <a href="{{ url('/') }}" class="back-link">← Kembali ke Katalog</a>
    </header>

    <main class="login-wrapper">
        {{-- Bagian Kiri: Branding --}}
        <section class="hero-side">
            <span class="eyebrow">Sweet Moments Start Here</span>
            <h1>Coffee Build Your Mind</h1>
            <p> Sistem manajemen internal Cafe De'Homebase </p>
            <a href="{{ route('menu.publik') }}" class="btn-outline">Lihat Menu Publik</a>
        </section>

        {{-- Bagian Kanan: Form Login --}}
        <section class="form-side">
            <h2 class="form-title">Login</h2>

            @if ($errors->any())
                <div class="error-box">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <input type="text" name="username" value="{{ old('username') }}" placeholder="username" required
                        autofocus>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="password" required>
                </div>
                <button type="submit" class="btn-login">Masuk</button>
            </form>

            <p class="form-note">Akses khusus Owner & Kasir Cafe De'Homebase</p>
        </section>
    </main>

</body>

</html>
