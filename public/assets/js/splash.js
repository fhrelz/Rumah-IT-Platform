/*
  Ini adalah file splash.js
  Ini HANYA berisi logika untuk animasi splash & loading.
*/

document.addEventListener('DOMContentLoaded', () => {

    const splashScreen = document.getElementById('splash-screen');
    
    // Fungsi untuk menyembunyikan layar
    function hideScreen(screenId) {
        const screen = document.getElementById(screenId);
        if (screen) {
            screen.classList.add('hidden');
        }
    }
    
    // Fungsi untuk menampilkan layar
    function showScreen(screenId) {
        const screen = document.getElementById(screenId);
        if (screen) {
            screen.classList.remove('hidden');
        }
    }

    /**
     * Memulai alur Splash Screen
     */
    function startSplashScreen() {
        if (!splashScreen) return;
        
        setTimeout(() => {
            splashScreen.classList.add('fade-out');
            
            setTimeout(() => {
                hideScreen('splash-screen');
                showScreen('loading-screen');
                startLoadingScreen();
            }, 750); // Waktu ini harus cocok dengan transisi CSS

        }, 2000); // Tampilkan splash screen selama 2 detik
    }

    /**
     * Memulai alur Loading Screen
     */
    function startLoadingScreen() {
        // Tampilkan loading screen selama 3 detik
        setTimeout(() => {
            hideScreen('loading-screen');
            // Setelah loading selesai, konten utama (login atau register)
            // akan muncul secara alami karena sudah tidak terhalang.
            // Kita tidak perlu memanggil showScreen('login-screen') lagi.
        }, 3000); 
    }

    // --- TITIK MULAI APLIKASI ---
    startSplashScreen();

});