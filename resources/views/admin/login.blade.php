<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - FIXS Construction</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #111417;
            background-image: radial-gradient(#22272e 1px, transparent 1px);
            background-size: 24px 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            border-radius: 8px;
            padding: 40px 35px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
            border-top: 4px solid #fcb900;
        }
        .login-logo {
            text-align: center;
            margin-bottom: 25px;
        }
        .login-logo img {
            height: 48px;
            margin-bottom: 10px;
        }
        .login-title {
            font-family: 'Oswald', sans-serif;
            font-size: 22px;
            color: #111;
            text-align: center;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .login-sub {
            text-align: center;
            font-size: 13.5px;
            color: #64748b;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14.5px;
        }
        .form-control:focus {
            outline: none;
            border-color: #fcb900;
            box-shadow: 0 0 0 3px rgba(252, 185, 0, 0.25);
        }
        .btn-submit {
            width: 100%;
            padding: 13px;
            background: #fcb900;
            color: #111;
            font-family: 'Oswald', sans-serif;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.5px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-transform: uppercase;
        }
        .btn-submit:hover {
            background: #e0a300;
            transform: translateY(-1px);
        }
        .alert {
            padding: 12px 14px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 13.5px;
        }
        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-logo">
        <img src="/assets/images/FIXs-Landscape-ACC-1.png" alt="FIXS Construction">
        <h1 class="login-title">PANEL ADMINISTRATOR</h1>
        <p class="login-sub">Masuk untuk mengelola seluruh konten website</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Email Administrator</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', 'admin@fixs.co.id') }}" required autofocus>
        </div>

        <div class="form-group">
            <label class="form-label">Kata Sandi (Password)</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fas fa-arrow-right-to-bracket"></i>
            <span>MASUK KE DASHBOARD</span>
        </button>
    </form>

    <div style="margin-top: 25px; text-align: center; font-size: 12.5px; color: #94a3b8;">
        &copy; 2026 PT. Frosta Inti Kreasi. All rights reserved.
    </div>
</div>

</body>
</html>

