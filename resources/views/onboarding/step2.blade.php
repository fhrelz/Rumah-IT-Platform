<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah IT - Step 2</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="onboarding-screen">

    <div class="onboarding-header">
        <a href="{{ route('onboarding.step1') }}" class="back-button">←</a>
        <div class="progress-container">
            <!-- Width 40% -->
            <div class="progress-fill" style="width: 40%;"></div>
        </div>
    </div>

    <div class="mascot-area">
        <div class="chat-bubble">
            Apa yang ingin kamu pelajari pada materi Sistem Informasi
        </div>
        <img src="{{ asset('assets/img/cat1.png') }}" onerror="this.src='https://placehold.co/120x120/png?text=Cat'" alt="Mascot" class="mascot-img">
    </div>

    <div class="options-grid">
        <a href="{{ route('onboarding.step3') }}" class="option-card">
            <img src="{{ asset('assets/img/UX2/webprog.png') }}" alt="Web Pemrograman">
            <span>Web Pemrograman</span>
        </a>
        <a href="{{ route('onboarding.step3') }}" class="option-card">
            <img src="{{ asset('assets/img/UX2/apkbasisdata.png') }}" alt="Aplikasi Basis Data">
            <span>Aplikasi Basis Data</span>
        </a>
        <a href="{{ route('onboarding.step3') }}" class="option-card">
            <img src="{{ asset('assets/img/UX2/analisdata.png') }}" alt="Analisis Data">
            <span>Analisis Data</span>
        </a>
        <a href="{{ route('onboarding.step3') }}" class="option-card">
            <img src="{{ asset('assets/img/UX2/uiux.png') }}" alt="UI/UX">
            <span>UI/UX (User Interface/ User Experience)</span>
        </a>
        <a href="{{ route('onboarding.step3') }}" class="option-card">
            <img src="{{ asset('assets/img/UX2/logikaalgo.png') }}" alt="Logika">
            <span>Logika & Algoritma</span>
        </a>
    </div>

</body>
</html>