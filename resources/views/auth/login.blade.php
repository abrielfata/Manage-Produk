<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Manajemen Produk</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 7H4C2.9 7 2 7.9 2 9v10c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2zm0 12H4V9h16v10zM12 3H8L6 7h2l1.5-3h5L16 7h2l-2-4h-4z"/>
                </svg>
            </div>
            <div class="login-title">Masuk ke Sistem</div>
            <div class="login-subtitle">Manajemen Produk — LSP Teknologi Digital</div>
        </div>

        @if(session('error'))
            <div class="alert alert-success" style="background:#FEF2F2; color:#991B1B; border-color:#B91C1C;">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.proses') }}" method="POST">
            @csrf

            @if(session('error'))
                <div class="alert alert-success" style="background:#FEF2F2; color:#991B1B; border-color:#B91C1C; margin-bottom:20px;">
                    ⚠ {{ session('error') }}
                </div>
            @endif

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                    placeholder="Masukkan email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="form-error">⚠ {{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control"
                    placeholder="Masukkan password" required>
                @error('password')
                    <div class="form-error">⚠ {{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn-login">Masuk</button>
        </form>
    </div>
</div>

</body>
</html>