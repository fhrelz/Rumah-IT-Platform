<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah IT - Selamat Datang</title>
    
    <!-- Impor Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Link ke CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        /* Animasi Splash Screen Khusus */
        @keyframes zoomInFade {
            0% {
                transform: scale(0.8);
                opacity: 0;
            }
            50% {
                transform: scale(1.1); /* Sedikit membesar melebihi ukuran normal */
                opacity: 1;
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes fadeOutSlideUp {
            0% {
                opacity: 1;
                transform: translateY(0);
            }
            100% {
                opacity: 0;
                transform: translateY(-20px);
                visibility: hidden;
            }
        }

        .splash-logo {
            animation: zoomInFade 1.2s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        .screen-exit {
            animation: fadeOutSlideUp 0.8s ease-in-out forwards;
        }

        /* Animasi Loading Dots yang lebih smooth */
        .loading-dots .dot {
            animation: pulse 1.5s infinite ease-in-out both;
        }
        
        .loading-dots .dot:nth-child(1) { animation-delay: -0.32s; }
        .loading-dots .dot:nth-child(2) { animation-delay: -0.16s; }
        
        @keyframes pulse {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }
    </style>
</head>
<body>

    <!-- Layar 1: Splash Screen (Logo) -->
    <div id="splash-screen" class="screen" style="background: white; z-index: 9999;">
        <div class="logo-container">
             <!-- Logo dengan animasi -->
            <img src="{{ asset('assets/img/logo_putih.png') }}" alt="Logo Rumah IT" class="splash-logo" style="width: 150px;">
        </div>
    </div>

    <!-- Layar 2: Loading Screen (Welcome Page) -->
    <div id="loading-screen" class="screen hidden" style="background: #f3f4f6; z-index: 9998;">
        <div class="logo-container">
            <img src="{{ asset('assets/img/logo_gelap.png') }}" alt="Logo Rumah IT" style="width: 120px; margin-bottom: 20px;">
        </div>
        
        <!-- Placeholder skeleton loading -->
        <div class="loading-placeholder-image" style="width: 80%; height: 200px; background: #e5e7eb; border-radius: 12px; margin-bottom: 15px;"></div>
        <div class="loading-placeholder-text-short" style="width: 60%; height: 20px; background: #e5e7eb; border-radius: 4px; margin-bottom: 10px;"></div>
        <div class="loading-placeholder-text-long" style="width: 80%; height: 20px; background: #e5e7eb; border-radius: 4px; margin-bottom: 30px;"></div>
        
        <div class="loading-dots" style="display: flex; gap: 8px;">
            <div class="dot" style="width: 10px; height: 10px; background: #d99028; border-radius: 50%;"></div>
            <div class="dot" style="width: 10px; height: 10px; background: #d99028; border-radius: 50%;"></div>
            <div class="dot" style="width: 10px; height: 10px; background: #d99028; border-radius: 50%;"></div>
        </div>
    </div>

    <!-- Konten (Login atau Register) -->
    <div id="main-content" class="hidden fade-in">
        @yield('content')
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const splashScreen = document.getElementById('splash-screen');
            const loadingScreen = document.getElementById('loading-screen');
            const mainContent = document.getElementById('main-content');

            // 1. Tampilkan Splash Screen (Logo Zoom In)
            setTimeout(() => {
                // Fade Out Splash Screen
                splashScreen.classList.add('screen-exit');

                // Tampilkan Loading Screen setelah splash mulai menghilang
                setTimeout(() => {
                    splashScreen.style.display = 'none';
                    loadingScreen.classList.remove('hidden');
                    
                    // 2. Tampilkan Loading Screen selama beberapa detik
                    setTimeout(() => {
                        loadingScreen.classList.add('screen-exit');
                        
                        // 3. Tampilkan Konten Utama (Login/Register)
                        setTimeout(() => {
                            loadingScreen.style.display = 'none';
                            mainContent.classList.remove('hidden');
                            // Hapus class screen dari container utama jika ada, 
                            // karena konten di dalamnya sudah punya class screen sendiri
                        }, 500);

                    }, 2500); // Lama loading screen

                }, 600); // Waktu transisi splash -> loading

            }, 2000); // Lama splash screen
        });
    </script>
</body>
</html>