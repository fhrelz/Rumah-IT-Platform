<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah IT - Buat Password Baru</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(180deg, #dfb95f 0%, #c0903c 40%, #5a3f16 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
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
        .auth-input {
            width: 100%;
            padding: 15px;
            background: #f9f9f9;
            border: none;
            border-radius: 12px;
            margin-bottom: 5px;
            font-family: 'Inter', sans-serif;
            box-sizing: border-box; /* Penting agar padding tidak melebar */
        }
        .auth-input:focus {
            outline: 2px solid #c05639;
            background: white;
        }
        .auth-btn {
            background-color: #c05639;
            color: white;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 25px;
            font-weight: 700;
            margin-top: 30px; /* Jarak lebih besar */
            cursor: pointer;
            font-size: 1rem;
        }
        .link-text { color: #8b5cf6; text-decoration: none; }
    </style>
</head>
<body>

    <div style="text-align: center; margin-bottom: 20px;">
        <img src="{{ asset('assets/img/logo_putih.png') }}" alt="Logo Rumah IT" style="width: 150px;">
    </div>

    <div class="auth-card">
        <h2 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 10px;">Buat Password Baru</h2>
        <p style="font-size: 0.85rem; color: #888; margin-bottom: 30px; line-height: 1.5;">
            Silahkan masukkan password baru untuk mengatur ulang kata sandi
        </p>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            
            <div style="margin-bottom: 15px; text-align: left;">
                <input type="password" name="password" class="auth-input" placeholder="Masukkan Password Baru. . ." required>
                @error('password')
                    <span style="color: red; font-size: 0.75rem; margin-left: 5px;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 15px;">
                <input type="password" name="password_confirmation" class="auth-input" placeholder="Konfirmasi Password . . ." required>
            </div>

            <button type="submit" class="auth-btn">Simpan</button> <!-- Tombol Simpan/Kirim -->
        </form>
        
        <div style="margin-top: 20px;">
            <a href="{{ route('login') }}" class="link-text" style="font-size: 0.8rem;">Kembali</a>
        </div>
    </div>

</body>
</html>