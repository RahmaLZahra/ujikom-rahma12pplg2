<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Register - Harvard Gallery</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                radial-gradient(circle at 0% 0%, rgba(165, 28, 48, 0.12) 0, transparent 45%),
                radial-gradient(circle at 100% 100%, rgba(199, 153, 0, 0.12) 0, transparent 45%),
                #f5f5f5;
        }

        .auth-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 28px 30px 26px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.16);
            border: 1px solid rgba(148, 163, 184, 0.25);
        }

        .auth-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }

        .auth-logo {
            width: 40px;
            height: 40px;
            border-radius: 999px;
            background: #A51C30;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .auth-title {
            font-size: 1.4rem;
            font-weight: 650;
            margin: 0;
            color: #111827;
        }

        .auth-subtitle {
            font-size: 0.9rem;
            color: #6b7280;
            margin: 2px 0 1.4rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            font-size: 0.9rem;
            margin-bottom: 0.35rem;
            color: #111827;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 0.7rem 0.8rem;
            border-radius: 0.6rem;
            border: 1px solid #d1d5db;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus {
            border-color: #A51C30;
            box-shadow: 0 0 0 1px rgba(165, 28, 48, 0.15);
        }

        .btn-primary {
            width: 100%;
            padding: 0.75rem;
            border-radius: 999px;
            border: none;
            background: #A51C30;
            color: #ffffff;
            font-weight: 600;
            cursor: pointer;
            font-size: 0.95rem;
            margin-top: 0.75rem;
            box-shadow: 0 8px 18px rgba(165, 28, 48, 0.3);
        }

        .btn-primary:hover {
            background: #8c1628;
            box-shadow: 0 10px 22px rgba(165, 28, 48, 0.4);
        }
        .auth-footer {
            margin-top: 1rem;
            font-size: 0.85rem;
            text-align: center;
            color: #6b7280;
        }

        .auth-footer a {
            color: #A51C30;
            text-decoration: none;
            font-weight: 500;
        }

        .error {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 0.75rem;
            border-radius: 0.6rem;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="auth-header">
        <div class="auth-logo">H</div>
        <div>
            <h1 class="auth-title">Daftar User</h1>
            <p class="auth-subtitle">Buat akun agar bisa memberikan like dan komentar pada koleksi foto.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="error">
            <ul style="margin: 0; padding-left: 1.1rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('user.register.submit') }}">
        @csrf
        <div class="form-group">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>
        <button type="submit" class="btn-primary">Daftar</button>
    </form>

    <div class="auth-footer">
        Sudah punya akun?
        <a href="{{ route('user.login') }}">Login</a>
    </div>

    <div class="auth-footer" style="margin-top: 0.4rem;">
        <a href="{{ route('homepage') }}">&larr; Kembali ke beranda</a>
    </div>
</div>
</body>
</html>
