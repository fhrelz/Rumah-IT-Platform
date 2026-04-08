<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah IT - Lupa Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        /* Override Background khusus halaman ini */
        body {
            background: linear-gradient(180deg, #dfb95f 0%, #c0903c 40%, #5a3f16 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }
        .logo-container-auth {
            text-align: center;
            margin-bottom: 20px;
        }
        .auth-card {
            background: white;
            padding: 40px 30px;
            border-radius: 30px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .auth-title {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 10px;
            color: #000;
        }
        .auth-desc {
            font-size: 0.85rem;
            color: #888;
            margin-bottom: 30px;
            line-height: 1.5;
        }
        .auth-input {
            width: 100%;
            padding: 15px;
            background: #f9f9f9;
            border: none;
            border-radius: 12px;
            margin-bottom: 5px;
            font-family: 'Inter', sans-serif;
        }
        .auth-input:focus {
            outline: 2px solid #c05639;
            background: white;
        }
        .auth-btn {
            background-color: #c05639; /* Warna Terakota */
            color: white;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 25px;
            font-weight: 700;
            margin-top: 20px;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 1rem;
        }
        .auth-btn:hover { background-color: #a0462d; }
        .link-text {
            color: #8b5cf6;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="logo-container-auth">
        <!-- Logo Putih -->
        <img src="{{ asset('assets/img/logo_putih.png') }}" alt="Logo Rumah IT" style="width: 150px;">
    </div>

    <div class="auth-card">
        <h2 class="auth-title">Lupa Password</h2>
        <p class="auth-desc">
            Silahkan masukkan email untuk mengatur ulang password
        </p>

        <!-- Pesan Error / Warning -->
        @if(session('warning'))
            <div style="background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 8px; font-size: 0.8rem; margin-bottom: 15px;">
                {{ session('warning') }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div style="margin-bottom: 15px; text-align: left;">
                <input type="email" name="email" class="auth-input" placeholder="Masukkan email. . ." required value="{{ old('email') }}">
                @error('email')
                    <span style="color: red; font-size: 0.75rem; margin-left: 5px;">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="auth-btn">Kirim</button>
        </form>

        <div style="margin-top: 25px; font-size: 0.8rem; color: #666;">
            Ingat Kata Sandi?<a href="{{ route('login') }}" class="link-text">Masuk</a>
        </div>
        
        <div style="margin-top: 10px;">
            <a href="{{ route('login') }}" class="link-text" style="font-size: 0.8rem;">Kembali</a>
        </div>
    </div>

</body>
</html>