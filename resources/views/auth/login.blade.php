<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Café De'Homebase</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="header-top">
        ☕ Café De'Homebase — Sistem Operasional & Kasir
    </div>

    <div class="container" style="max-width: 430px; margin-top: 60px;">
        <div class="card">
            <h2 style="text-align: center;">Login Staf / Owner</h2>
            <p style="text-align: center; color: #666; font-size: 14px; margin-bottom: 20px;">
                Silakan masuk menggunakan akun Owner atau Kasir
            </p>

            @if (session('error'))
                <div
                    style="background:#f8d7da; color:#842029; padding:12px; border-radius:8px; margin-bottom:15px; font-size:14px;">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Masukkan username (owner / kasir)" required
                        autofocus>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn"
                    style="width: 100%; background-color: #6f4e37; color: white; padding: 12px;">
                    Masuk ke Sistem
                </button>
            </form>

            <div
                style="margin-top: 18px; padding-top: 12px; border-top: 1px dashed #ddd; font-size: 13px; color: #666;">
                <strong>Akun Demo:</strong><br>
                • Owner (Akses Penuh): <code>owner</code> / <code>12345</code><br>
                • Kasir (Operasional): <code>kasir</code> / <code>12345</code>
            </div>
        </div>
    </div>

    <div class="footer">
        © 2026 Café De'Homebase — Jl. Asrama Tribrata, Duri, Riau
    </div>
</body>

</html>
