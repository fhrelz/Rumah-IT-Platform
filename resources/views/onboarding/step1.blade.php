<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah IT - Step 1</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="onboarding-screen">

    <!-- Header: Back & Progress -->
    <div class="onboarding-header">
        <a href="{{ route('home') }}" class="back-button">←</a>
        <div class="progress-container">
            <!-- Width 20% untuk Step 1 -->
            <div class="progress-fill" style="width: 20%;"></div>
        </div>
    </div>

    <!-- Mascot & Question -->
    <div class="mascot-area">
        <div class="chat-bubble">
            Teknologi Informasi apa yang kau pelajari?
        </div>
        <img src="{{ asset('assets/img/cat1.png') }}" onerror="this.src='https://placehold.co/120x120/png?text=Cat'" alt="Mascot" class="mascot-img">
    </div>

    <!-- Options Grid -->
    <div class="options-grid">
        <!-- Pilihan 1 -->
        <a href="{{ route('onboarding.step2') }}" class="option-card">
            <img src="{{ asset('assets/img/UX1/si.png') }}" alt="Sistem Informasi">
            <span>Sistem Informasi</span>
        </a>
        <!-- Pilihan 2 -->
        <a href="{{ route('onboarding.step2') }}" class="option-card">
            <img src="{{ asset('assets/img/UX1/rpl.png') }}" alt="RPL">
            <span>Rekayasa Perangkat Lunak</span>
        </a>
        <!-- Pilihan 3 -->
        <a href="{{ route('onboarding.step2') }}" class="option-card">
            <img src="{{ asset('assets/img/UX1/tk.png') }}" alt="Teknik Komputer">
            <span>Teknik Komputer</span>
        </a>
        <!-- Pilihan 4 -->
        <a href="{{ route('onboarding.step2') }}" class="option-card">
            <img src="{{ asset('assets/img/UX1/ilkom.png') }}" alt="Ilmu Komputer">
            <span>Ilmu Komputer</span>
        </a>
        <!-- Pilihan 5 -->
        <a href="{{ route('onboarding.step2') }}" class="option-card">
            <img src="{{ asset('assets/img/UX1/it.png') }}" alt="Informatika">
            <span>Informatika</span>
        </a>
    </div>

</body>
</html>