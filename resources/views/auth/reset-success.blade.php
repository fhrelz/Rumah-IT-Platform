<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah IT - Sukses</title>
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
            padding: 50px 30px;
            border-radius: 30px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .success-circle {
            width: 80px;
            height: 80px;
            background-color: #eff6ff; /* Biru muda background */
            border: 2px solid #3b82f6; /* Biru border */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
        }
        .success-check {
            color: #3b82f6;
            font-size: 2.5rem; /* Ukuran checklist */
            line-height: 0;
        }
        .auth-btn {
            background-color: #c05639;
            color: white;
            display: inline-block;
            width: 150px;
            padding: 12px;
            border: none;
            border-radius: 25px;
            font-weight: 700;
            margin-top: 30px;
            cursor: pointer;
            text-decoration: none;
            font-size: 1rem;
        }
        .auth-btn:hover { background-color: #a0462d; }
    </style>
</head>
<body>

    <div style="text-align: center; margin-bottom: 20px;">
        <img src="{{ asset('assets/img/logo_putih.png') }}" alt="Logo Rumah IT" style="width: 150px;">
    </div>

    <div class="auth-card">
        <div class="success-circle">
            <!-- Ikon Checklist (SVG) -->
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#3b82f6" width="40" height="40">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
        </div>
        
        <h3 style="color: #666; font-weight: 700; margin: 0; font-size: 1.1rem;">Password berhasil diubah</h3>

        <div style="font-size: 0.85rem; color: #dc2626; margin-top: 10px; font-style: italic;">
            *Password telah dirubah
        </div>
        
        <a href="{{ route('login') }}" class="auth-btn">Kembali</a>
    </div>

</body>
</html>