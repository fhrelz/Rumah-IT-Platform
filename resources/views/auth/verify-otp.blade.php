<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah IT - Verifikasi OTP</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Style Sama seperti di atas */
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
        .auth-btn {
            background-color: #c05639;
            color: white;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 25px;
            font-weight: 700;
            cursor: pointer;
            font-size: 1rem;
            margin-top: 20px;
        }
        /* Style Khusus OTP */
        .otp-container {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            margin: 30px 0;
        }
        .otp-input {
            width: 50px;
            height: 50px;
            border: 2px solid #ccc;
            border-radius: 12px;
            font-size: 1.5rem;
            text-align: center;
            font-weight: bold;
            color: #333;
        }
        .otp-input:focus {
            border-color: #c05639;
            outline: none;
            background-color: #fff8f6;
        }
        .link-text { color: #8b5cf6; text-decoration: none; }
    </style>
</head>
<body>

    <div style="text-align: center; margin-bottom: 20px;">
        <img src="{{ asset('assets/img/logo_putih.png') }}" alt="Logo Rumah IT" style="width: 150px;">
    </div>

    <div class="auth-card">
        <h2 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 10px;">Lupa Password</h2>
        <p style="font-size: 0.85rem; color: #888; line-height: 1.5; margin-bottom: 20px;">
            Kami mengirimkan kode ke <strong>{{ session('reset_email') }}</strong><br>
            Masukkan 5 digit kode yang terkirim ke email
        </p>

        <!-- Pesan Sukses Kirim Ulang -->
        @if(session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 8px; border-radius: 8px; font-size: 0.75rem; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('password.verify') }}" method="POST">
            @csrf
            <div class="otp-container">
                <!-- Input OTP 5 Digit dengan Auto-Focus -->
                <input type="text" name="otp_1" class="otp-input" maxlength="1" oninput="moveToNext(this, 'otp_2')">
                <input type="text" name="otp_2" id="otp_2" class="otp-input" maxlength="1" oninput="moveToNext(this, 'otp_3')">
                <input type="text" name="otp_3" id="otp_3" class="otp-input" maxlength="1" oninput="moveToNext(this, 'otp_4')">
                <input type="text" name="otp_4" id="otp_4" class="otp-input" maxlength="1" oninput="moveToNext(this, 'otp_5')">
                <input type="text" name="otp_5" id="otp_5" class="otp-input" maxlength="1">
            </div>

            @error('otp')
                <div style="color: red; font-size: 0.8rem; margin-top: -10px; margin-bottom: 10px;">{{ $message }}</div>
            @enderror

            <button type="submit" class="auth-btn">Verifikasi</button>
        </form>

        <div style="margin-top: 25px; font-size: 0.8rem; color: #666;">
            Tidak Terkirim? <a href="#" onclick="document.getElementById('resend-form').submit(); return false;" class="link-text">Kirim Ulang</a>
        </div>
        
        <div style="margin-top: 10px;">
            <a href="{{ route('password.request') }}" class="link-text" style="font-size: 0.8rem;">Kembali</a>
        </div>

        <!-- Form Hidden untuk Kirim Ulang -->
        <form id="resend-form" action="{{ route('password.email') }}" method="POST" style="display: none;">
            @csrf
            <input type="hidden" name="email" value="{{ session('reset_email') }}">
        </form>
    </div>

    <script>
        // Script pindah otomatis ke kotak selanjutnya saat mengetik
        function moveToNext(current, nextFieldID) {
            if (current.value.length >= 1) {
                document.getElementById(nextFieldID).focus();
            }
        }
    </script>

</body>
</html>