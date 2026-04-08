<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah IT - Step 4</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="onboarding-screen">

    <div class="onboarding-header">
        <a href="{{ route('onboarding.step3') }}" class="back-button">←</a>
        <div class="progress-container">
            <!-- Width 80% -->
            <div class="progress-fill" style="width: 80%;"></div>
        </div>
    </div>

    <div class="mascot-area">
        <div class="chat-bubble">
            Pemrograman apa yang ingin kau pelajari?
        </div>
        <img src="{{ asset('assets/img/cat_laptop.png') }}" onerror="this.src='https://placehold.co/120x120/png?text=Cat'" alt="Mascot" class="mascot-img">
    </div>

    <div class="options-grid">
        <a href="{{ route('onboarding.step5') }}" class="option-card">
            <img src="https://placehold.co/60x60/e0f2fe/orange?text=HTML" alt="HTML">
            <span style="font-weight: 700;">HTML</span>
            <p>(HyperText Markup Language)</p>
        </a>
        <a href="{{ route('onboarding.step5') }}" class="option-card">
            <img src="https://placehold.co/60x60/e0f2fe/blue?text=CSS" alt="CSS">
            <span style="font-weight: 700;">CSS</span>
            <p>(Cascading Style Sheets)</p>
        </a>
        <a href="{{ route('onboarding.step5') }}" class="option-card">
            <img src="https://placehold.co/60x60/e0f2fe/yellow?text=JS" alt="JS">
            <span style="font-weight: 700;">JS</span>
            <p>(Java Script)</p>
        </a>
        <a href="{{ route('onboarding.step5') }}" class="option-card">
            <img src="https://placehold.co/60x60/e0f2fe/blue?text=Py" alt="Python">
            <span style="font-weight: 700;">Python</span>
        </a>
        <a href="{{ route('onboarding.step5') }}" class="option-card">
            <img src="https://placehold.co/60x60/e0f2fe/purple?text=PHP" alt="PHP">
            <span style="font-weight: 700;">PHP</span>
            <p>(Hypertext Preprocessor)</p>
        </a>
    </div>

</body>
</html>