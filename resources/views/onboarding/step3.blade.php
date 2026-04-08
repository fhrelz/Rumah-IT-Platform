<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah IT - Step 3</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="onboarding-screen">

    <div class="onboarding-header">
        <a href="{{ route('onboarding.step2') }}" class="back-button">←</a>
        <div class="progress-container">
            <!-- Width 60% -->
            <div class="progress-fill" style="width: 60%;"></div>
        </div>
    </div>

    <div class="mascot-area">
        <div class="chat-bubble">
            Berapa banyak bahasa pemrograman yang kamu tahu?
        </div>
        <img src="{{ asset('assets/img/cat1.png') }}" onerror="this.src='https://placehold.co/120x120/png?text=Cat'" alt="Mascot" class="mascot-img">
    </div>

    <div class="options-grid">
        <a href="{{ route('onboarding.step4') }}" class="option-card">
            <img src="{{ asset('assets/img/UX3/caty1.png') }}" alt="Baru Mulai">
            <span>Aku baru mulai belajar bahasa pemrograman</span>
        </a>
        <a href="{{ route('onboarding.step4') }}" class="option-card">
            <img src="{{ asset('assets/img/UX3/caty2.png') }}" alt="Tahu Beberapa">
            <span>Aku tahu beberapa bahasa pemrograman</span>
        </a>
        <a href="{{ route('onboarding.step4') }}" class="option-card">
            <img src="{{ asset('assets/img/UX3/caty3.png') }}" alt="Bisa Sederhana">
            <span>Aku bisa menggunakan bahasa pemrograman yang sederhana</span>
        </a>
        <a href="{{ route('onboarding.step4') }}" class="option-card">
            <img src="{{ asset('assets/img/UX3/caty4.png') }}" alt="Menggunakan Beberapa">
            <span>Aku bisa menggunakan beberapa bahasa pemrograman</span>
        </a>
        <a href="{{ route('onboarding.step4') }}" class="option-card">
            <img src="{{ asset('assets/img/UX3/caty5.png') }}" alt="Mahir">
            <span>Aku sudah mahir menggunakan bahasa pemrograman</span>
        </a>
    </div>

</body>
</html>