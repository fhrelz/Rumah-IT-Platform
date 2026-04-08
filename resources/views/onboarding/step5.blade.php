<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah IT - Step 5</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="onboarding-screen">

    <div class="onboarding-header">
        <a href="{{ route('onboarding.step4') }}" class="back-button">←</a>
        <div class="progress-container">
            <!-- Width 100% -->
            <div class="progress-fill" style="width: 100%;"></div>
        </div>
    </div>

    <div class="mascot-area">
        <div class="chat-bubble">
            Berikut yang akan kamu peroleh dalam pembelajaran
        </div>
        <img src="{{ asset('assets/img/UX3/caty1.png') }}" onerror="this.src='https://placehold.co/120x120/png?text=Cat'" alt="Mascot" class="mascot-img">
    </div>

    <div class="results-container">
        <!-- Result Item 1 -->
        <div class="result-card">
            <div class="result-icon">
                <img src="{{ asset('assets/img/UX5/c.png') }}" alt="Icon">
            </div>
            <div class="result-text">
                <h4 style="margin:0; font-size:1rem;">Paham bahasa pemrograman</h4>
                <p style="margin:0; font-size:0.8rem; color:#666;">Latihan dengan berbagai bahasa pemrograman</p>
            </div>
        </div>

        <!-- Result Item 2 -->
        <div class="result-card">
            <div class="result-icon">
                <img src="{{ asset('assets/img/UX5/coding.png') }}" alt="Icon">
            </div>
            <div class="result-text">
                <h4 style="margin:0; font-size:1rem;">Bisa Coding</h4>
                <p style="margin:0; font-size:0.8rem; color:#666;">Dapat belajar mengenai dasar-dasar dari coding</p>
            </div>
        </div>

        <!-- Result Item 3 -->
        <div class="result-card">
            <div class="result-icon">
                <img src="{{ asset('assets/img/UX5/web.png') }}" alt="Icon">
            </div>
            <div class="result-text">
                <h4 style="margin:0; font-size:1rem;">Membuat Website & Aplikasi</h4>
                <p style="margin:0; font-size:0.8rem; color:#666;">Dapat mengimplementasikan menjadi sebuah karya</p>
            </div>
        </div>
    </div>

    <!-- Tombol LANJUTKAN ke Perpustakaan -->
    <div class="next-button-container">
        <!-- Menggunakan Form POST untuk menyimpan data permanen -->
        <form action="{{ route('onboarding.finish') }}" method="POST">
            @csrf
            <button type="submit" class="btn-next">
                LANJUTKAN 
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </button>
        </form>
    </div>

</body>
</html>