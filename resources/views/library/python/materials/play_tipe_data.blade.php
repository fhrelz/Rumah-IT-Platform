<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Game Python - Tipe Data</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* --- CORE STYLES --- */
        * { box-sizing: border-box; user-select: none; -webkit-tap-highlight-color: transparent; }
        body { margin: 0; padding: 0; background-color: #1a1a1a; font-family: 'Nunito', sans-serif; height: 100vh; display: flex; justify-content: center; align-items: center; overflow: hidden; }

        /* Frame HP */
        #game-container {
            width: 100%; height: 100%;
            background-color: #000;
            background-size: cover; background-position: center;
            position: relative; overflow: hidden;
            box-shadow: 0 0 50px rgba(0,0,0,0.5);
            transition: background-image 0.5s ease-in-out;
        }
        @media (min-width: 768px) {
            #game-container { width: 420px; height: 850px; max-height: 95vh; border-radius: 30px; border: 8px solid #333; }
        }

        /* --- KARAKTER (MEDIUM SHOT FIX) --- */
        .character-stage {
            position: absolute; bottom: 0; left: 0; width: 100%; height: 100%;
            display: flex; justify-content: center; align-items: flex-end;
            pointer-events: none; z-index: 10; overflow: hidden;
        }
        .char-img {
            /* MEDIUM SHOT: Perbesar gambar dan turunkan */
            width: 170%; 
            max-width: unset; 
            margin-bottom: -70%; 
            filter: drop-shadow(0 0 10px rgba(255,255,255,0.2));
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275), opacity 0.2s, filter 0.2s;
            transform-origin: bottom center;
        }
        .char-active { transform: scale(1.02); filter: brightness(1.1) drop-shadow(0 0 15px rgba(255,255,255,0.3)); z-index: 2; opacity: 1; }
        .char-inactive { transform: scale(0.98); filter: brightness(0.7) grayscale(0.2); z-index: 1; opacity: 0.9; }

        /* --- UI ELEMENTS --- */
        .dialog-box {
            position: absolute; bottom: 25px; left: 15px; right: 15px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px; padding: 30px 20px 35px 20px;
            border: 3px solid #4a5568;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            z-index: 20; min-height: 150px; display: none; cursor: pointer;
        }
        .char-name-tag {
            position: absolute; top: -20px; left: 20px;
            padding: 5px 25px; border-radius: 15px;
            font-weight: 900; color: white; border: 2px solid white;
            text-transform: uppercase; letter-spacing: 1px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
        }
        .dialog-text { font-size: 1.05rem; color: #2d3748; line-height: 1.5; font-weight: 700; }
        
        .user-box {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            width: 90%; background: rgba(0, 0, 0, 0.9); color: white;
            border-radius: 20px; padding: 30px; border: 2px solid rgba(255,255,255,0.3);
            z-index: 25; text-align: center; cursor: pointer; display: none;
            backdrop-filter: blur(5px); animation: popIn 0.3s;
        }
        .user-text { font-size: 1.1rem; font-weight: 700; font-style: italic; }
        .user-label { font-size: 0.8rem; text-transform: uppercase; color: #d99028; font-weight: 900; margin-bottom: 10px; display: block; }

        .quiz-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.95); z-index: 60; display: none;
            flex-direction: column; justify-content: center; padding: 20px;
        }
        .quiz-card { background: white; border-radius: 20px; padding: 25px; text-align: center; animation: slideUp 0.3s; width: 100%; max-width: 400px; margin: 0 auto; }
        .quiz-question { font-size: 1.1rem; font-weight: 800; color: #1f2937; margin-bottom: 20px; text-align: left; }
        .quiz-options { display: flex; flex-direction: column; gap: 10px; }
        .quiz-btn {
            background: #f3f4f6; border: 2px solid #e5e7eb; padding: 15px;
            border-radius: 12px; font-weight: 700; color: #4b5563; cursor: pointer;
            text-align: left; transition: 0.2s; position: relative; font-size: 0.95rem;
        }
        .quiz-btn:active { transform: scale(0.98); }
        .quiz-btn.correct { background: #dcfce7; border-color: #22c55e; color: #15803d; }
        .quiz-btn.wrong { background: #fee2e2; border-color: #ef4444; color: #b91c1c; }

        .wrong-popup {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            background: white; padding: 30px; border-radius: 20px; text-align: center;
            box-shadow: 0 0 30px rgba(0,0,0,0.5); z-index: 100; display: none; width: 80%;
            border: 4px solid #ef4444; animation: shake 0.5s;
        }
        .wrong-title { color: #ef4444; font-size: 1.5rem; font-weight: 900; margin-bottom: 10px; }
        .wrong-desc { color: #666; margin-bottom: 20px; }
        .btn-retry { background: #ef4444; color: white; border: none; padding: 10px 25px; border-radius: 10px; font-weight: 800; cursor: pointer; }

        .chapter-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: #d99028; z-index: 100; display: none;
            flex-direction: column; justify-content: center; align-items: center; color: white;
            text-align: center; animation: fadeIn 0.5s;
        }
        .chapter-title { font-size: 2rem; font-weight: 900; margin: 0; text-transform: uppercase; }
        .chapter-subtitle { font-size: 1.1rem; margin-top: 10px; opacity: 0.9; }

        .btn-exit { position: absolute; top: 20px; right: 20px; background: rgba(0,0,0,0.4); border: 2px solid rgba(255,255,255,0.2); padding: 8px; border-radius: 50%; color: white; cursor: pointer; z-index: 50; }
        
        .start-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.95); z-index: 300; display: flex; flex-direction: column; justify-content: center; align-items: center; color: white; text-align: center; }
        .btn-play-audio { background: #22c55e; color: white; border: none; padding: 15px 40px; border-radius: 50px; font-weight: 800; font-size: 1.2rem; cursor: pointer; box-shadow: 0 0 20px rgba(34, 197, 94, 0.5); animation: pulse 1.5s infinite; margin-top: 20px; }

        .btn-audio { position: absolute; top: 60px; right: 20px; background: rgba(0,0,0,0.4); border: 2px solid rgba(255,255,255,0.2); padding: 8px; border-radius: 50%; color: white; cursor: pointer; z-index: 50; }

        .ending-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: #fff; z-index: 70; display: none; flex-direction: column; justify-content: center; align-items: center; padding: 30px; text-align: center; }
        .end-title { font-size: 2rem; color: #d99028; font-weight: 900; margin-bottom: 20px; }
        .end-xp { font-size: 1.5rem; font-weight: 800; color: #f59e0b; margin-bottom: 40px; }
        .btn-finish { background: #d99028; color: white; padding: 15px 40px; border-radius: 50px; font-weight: 800; border: none; cursor: pointer; font-size: 1.1rem; box-shadow: 0 5px 15px rgba(217, 144, 40, 0.4); }

        .resume-modal { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 200; display: none; flex-direction: column; justify-content: center; align-items: center; }
        .resume-card { background: white; padding: 30px; border-radius: 20px; text-align: center; width: 80%; }
        .btn-resume { background: #d99028; color: white; padding: 12px 25px; border-radius: 10px; border: none; font-weight: 800; margin-top: 10px; cursor: pointer; width: 100%; margin-bottom: 10px; }
        .btn-restart { background: transparent; color: #666; border: 2px solid #ccc; padding: 12px 25px; border-radius: 10px; font-weight: 800; cursor: pointer; width: 100%; }

        /* Animation Keyframes */
        @keyframes popIn { from { transform: translate(-50%, -50%) scale(0.8); opacity: 0; } to { transform: translate(-50%, -50%) scale(1); opacity: 1; } }
        @keyframes slideUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.05); } 100% { transform: scale(1); } }
        @keyframes shake { 0%, 100% { transform: translate(-50%, -50%); } 10%, 30%, 50%, 70%, 90% { transform: translate(-55%, -50%); } 20%, 40%, 60%, 80% { transform: translate(-45%, -50%); } }
        .next-indicator { position: absolute; bottom: 10px; right: 15px; color: #d99028; font-size: 1.2rem; animation: bounce 1s infinite; }
        @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(5px); } }

    </style>
</head>
<body>

    <div id="game-container">
        
        <!-- AUDIO PLAYER -->
        <audio id="bgm" loop><source src="{{ asset('assets/audio/bgm_santai.mp3') }}" type="audio/mpeg"></audio>
        <audio id="sfx_correct"><source src="{{ asset('assets/audio/sfx_correct.mp3') }}" type="audio/mpeg"></audio>
        <audio id="sfx_wrong"><source src="{{ asset('assets/audio/sfx_wrong.mp3') }}" type="audio/mpeg"></audio>

        <!-- Overlay Start -->
        <div id="start-overlay" class="start-overlay">
            <h1 style="margin-bottom: 10px;">Tipe Data & Operator</h1>
            <p style="opacity: 0.8; font-size: 0.9rem;">13 Tahap • XP Berlimpah</p>
            <button class="btn-play-audio" onclick="initGame()">MULAI PETUALANGAN</button>
        </div>

        <!-- Tombol Keluar -->
        <button class="btn-exit" onclick="confirmExit()">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" width="24" height="24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>

        <!-- Tombol Audio -->
        <button class="btn-audio" onclick="toggleAudio()">
            <svg id="icon-sound" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" width="24" height="24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" /></svg>
        </button>

        <!-- Layer Karakter -->
        <div class="character-stage">
            <img id="char-left" class="char-img" style="display: none; margin-right: -40px;">
            <img id="char-center" class="char-img" style="display: none;">
            <img id="char-right" class="char-img" style="display: none; margin-left: -40px;">
        </div>

        <!-- Dialog Box NPC -->
        <div id="npc-box" class="dialog-box" onclick="nextScript()">
            <div id="char-name" class="char-name-tag">Name</div>
            <div id="dialog-text" class="dialog-text">...</div>
            <div class="next-indicator">▼</div>
        </div>

        <!-- User Response Box -->
        <div id="user-box" class="user-box" onclick="nextScript()">
            <span class="user-label">GILIRANMU</span>
            <div id="user-text" class="user-text">...</div>
            <div style="margin-top:15px; font-size:0.7rem; color:#ccc;">(Ketuk layar untuk lanjut)</div>
        </div>

        <!-- Kuis Overlay -->
        <div id="quiz-overlay" class="quiz-overlay">
            <div class="quiz-card">
                <div class="quiz-header">
                    <span style="font-weight: 800; color: #d99028; font-size: 1.2rem;">KUIS</span>
                    <span id="quiz-xp" style="font-size: 0.9rem; color: #666; font-weight: bold;">+XP</span>
                </div>
                <div id="quiz-question" class="quiz-question">...</div>
                <div id="quiz-options" class="quiz-options"></div>
            </div>
        </div>
        
        <!-- POPUP SALAH JAWABAN -->
        <div id="wrong-popup" class="wrong-popup">
            <div style="font-size: 3rem; margin-bottom: 10px;">❌</div>
            <div class="wrong-title">Jawaban Salah!</div>
            <p class="wrong-desc">Poin XP sesi ini berkurang -5.<br>Coba lagi ya!</p>
            <button class="btn-retry" onclick="closeWrongPopup()">COBA LAGI</button>
        </div>

        <!-- Chapter Overlay -->
        <div id="chapter-overlay" class="chapter-overlay">
            <h1 id="chapter-title" class="chapter-title">BAB 1</h1>
            <p id="chapter-subtitle" class="chapter-subtitle">Judul Materi</p>
            <div style="margin-top:20px; font-size:0.9rem; opacity:0.8;">Energi -1</div>
        </div>
        
        <!-- Resume Modal -->
        <div id="resume-modal" class="resume-modal">
            <div class="resume-card">
                <h2 style="color:#333; margin-bottom:10px;">Lanjut Belajar?</h2>
                <p style="color:#666; font-size:0.9rem; margin-bottom:20px;">Kamu memiliki progres tersimpan.</p>
                <button class="btn-resume" onclick="resumeGame()">Lanjut</button>
                <button class="btn-restart" onclick="restartGame()">Mulai Ulang</button>
            </div>
        </div>

        <!-- Ending Screen -->
        <div id="ending-overlay" class="ending-overlay">
            <img src="{{ asset('assets/img/cat_laptop.png') }}" style="width: 120px; margin-bottom: 20px;">
            <div class="end-title">SELAMAT!</div>
            <p style="color: #666; margin-bottom: 5px;">Kamu telah menyelesaikan materi:</p>
            <h3 style="margin: 0 0 20px 0; color: #333;">Tipe Data & Operator</h3>
            <div class="end-xp" id="total-score">+XP</div>
            <button class="btn-finish" onclick="window.location.href='{{ route('library.python.pemula') }}'">KEMBALI KE MENU</button>
        </div>
    </div>

    <!-- SCRIPT LOGIC -->
    <script>
        const userName = "{{ Auth::user()->name }}";
        const keyMaterial = "python_pemula_tipe_data"; // Key unik untuk Tipe Data
        const baseUrl = "{{ url('/') }}";
        const imgPath = baseUrl + "/assets/img/";
        const audioPath = baseUrl + "/assets/audio/";
        
        // Assets
        const bgRoom = imgPath + "dg_dalam_ruangan.jpg";
        const bgSchool = imgPath + "bg_luar_sekolah.jpg"; 
        const bgLibrary = imgPath + "bg_perpustakaan.jpg";

        // Audio
        const bgm = document.getElementById('bgm');
        const sfxCorrect = document.getElementById('sfx_correct');
        const sfxWrong = document.getElementById('sfx_wrong');
        
        let isMuted = false;
        let totalXP = 0;
        let currentBgmSrc = "";
        let currentQuizXP = 0;

        // --- SKENARIO LENGKAP TIPE DATA & OPERATOR ---
        const storyScript = [
            // --- BAB 1: TIPE DATA DASAR (125 XP, -1 Energy) ---
            { type: 'music', mode: 'santai' },
            { type: 'chapter', title: 'BAB 1', subtitle: 'Tipe Data Dasar', xp_bonus: 125, energy_cost: 1 },
            { type: 'bg', src: bgRoom },
            
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Selamat datang di Bab baru. Kali ini kita akan membahas fondasi penting dalam pemrograman Python, yaitu Tipe Data Dasar." },
            { type: 'user', text: "Kelihatannya banyak sekali jenisnya..." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Tersenyum.png', text: "Tenang saja. Tipe data itu seperti wadah. Setiap wadah punya fungsi masing-masing untuk menyimpan informasi." },
            
            // Boolean
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Kita mulai dari yang paling sederhana, yaitu Boolean. Tipe data ini hanya memiliki dua nilai: True dan False." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Biasanya dipakai untuk kondisi, seperti benar atau salah." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Contohnya: True atau False" },
            { type: 'user', text: "Oh, jadi cuma dua kemungkinan saja." },

            // String
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Berikutnya adalah String. String digunakan untuk menyimpan teks, huruf, atau kalimat." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Contohnya: 'Kamu cantik'" },
            { type: 'npc', char: 'Yui', mood: 'Yui_Menghela_Nafas.png', text: "...Renji, contoh string-nya kok begitu?" },
            { type: 'user', text: "Sepertinya bukan contoh biasa." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "String memang sering dipakai untuk menampilkan pesan ke pengguna. Tapi... contoh itu membuatku sedikit malu." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Ini hanya contoh teknis. Fokus pada konsepnya." },

            // Integer
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Tipe data Integer digunakan untuk menyimpan bilangan bulat." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Contohnya: 25 atau 1209" },
            { type: 'user', text: "Berarti tanpa koma, ya." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Tersenyum.png', text: "Tepat sekali." },

            // Float
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Tapi jika bilangan itu memiliki koma, maka digunakan tipe data Float." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Contohnya: 3.14" },
            { type: 'user', text: "Mirip angka desimal di matematika." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Benar. Dalam Python, tanda koma diganti dengan titik." },

            // List, Tuple, Dict intro
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Terakhir, ada tipe data kompleks seperti List, Tuple, dan Dictionary." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "List untuk kumpulan data yang bisa diubah, Tuple tidak bisa diubah, dan Dictionary menyimpan pasangan key-value." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Kita akan bahas detailnya nanti. Sekarang fokus ke dasar dulu." },

            // --- KUIS 1 (125 XP, -1 Energi) ---
            { type: 'music', mode: 'tegang' },
            { type: 'chapter', title: 'KUIS 1', subtitle: 'Tipe Data Dasar', xp_bonus: 0, energy_cost: 1 },
            { 
                type: 'quiz', 
                question: "Tipe data yang hanya memiliki nilai True dan False disebut...",
                options: [{text:"Integer", c:false}, {text:"String", c:false}, {text:"Boolean", c:true}, {text:"Float", c:false}], xp: 40
            },
            { 
                type: 'quiz', 
                question: "Manakah contoh penulisan String yang benar?",
                options: [{text:"halo", c:false}, {text:"123", c:false}, {text:"\"Halo Dunia\"", c:true}, {text:"True", c:false}], xp: 40
            },
            { 
                type: 'quiz', 
                question: "Nilai 3.14 termasuk tipe data...",
                options: [{text:"Integer", c:false}, {text:"Float", c:true}, {text:"Boolean", c:false}], xp: 45
            },

            // --- BAB 2: KONVERSI TIPE DATA (125 XP, -1 Energi) ---
            { type: 'music', mode: 'santai' },
            { type: 'chapter', title: 'BAB 2', subtitle: 'Konversi Tipe Data', xp_bonus: 125, energy_cost: 1 },
            { type: 'bg', src: bgLibrary },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Kita lanjut ke Konversi Tipe Data. Ini berarti mengubah satu jenis data ke jenis lain." },
            { type: 'user', text: "Seperti mengubah angka biasa jadi angka berkoma?" },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Tepat. Gunakan int() untuk mengubah ke bulat, float() untuk pecahan, dan str() untuk teks." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Menghela_Nafas.png', text: "Tapi ingat, int(2.5) hasilnya adalah 2. Angka di belakang koma dihilangkan, bukan dibulatkan." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Konversi ini penting saat menerima input dari pengguna, karena input() selalu menghasilkan String." },

            // --- KUIS 2 (125 XP, -1 Energi) ---
            { type: 'music', mode: 'tegang' },
            { type: 'chapter', title: 'KUIS 2', subtitle: 'Konversi Data', xp_bonus: 0, energy_cost: 1 },
            { 
                type: 'quiz', question: "Fungsi untuk mengubah float menjadi integer adalah...",
                options: [{text:"float()", c:false}, {text:"int()", c:true}, {text:"str()", c:false}], xp: 60
            },
            { 
                type: 'quiz', question: "Hasil dari int(3.8) adalah...",
                options: [{text:"4", c:false}, {text:"3", c:true}, {text:"3.8", c:false}], xp: 65
            },

            // --- BAB 3: OPERATOR ARITMATIKA (125 XP, -1 Energi) ---
            { type: 'music', mode: 'santai' },
            { type: 'chapter', title: 'BAB 3', subtitle: 'Operator Aritmatika', xp_bonus: 125, energy_cost: 1 },
            { type: 'bg', src: bgSchool },
            { type: 'npc', char: 'Yui', mood: 'Yui_Tersenyum.png', text: "Operator aritmatika digunakan untuk perhitungan matematika dasar." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Ada Penjumlahan (+), Pengurangan (-), Perkalian (*), dan Pembagian (/)." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Ada juga Pemangkatan (**), Pembagian Bulat (//), dan Modulus (%) untuk sisa bagi." },
            { type: 'user', text: "Jadi 7 // 2 hasilnya 3?" },
            { type: 'npc', char: 'Renji', mood: 'Renji_Tersenyum.png', text: "Betul. Dan 7 % 2 hasilnya 1." },

            // --- KUIS 3 (125 XP, -1 Energi) ---
            { type: 'music', mode: 'tegang' },
            { type: 'chapter', title: 'KUIS 3', subtitle: 'Aritmatika', xp_bonus: 0, energy_cost: 1 },
            { 
                type: 'quiz', question: "Operator untuk pemangkatan adalah...",
                options: [{text:"*", c:false}, {text:"//", c:false}, {text:"**", c:true}, {text:"%", c:false}], xp: 60
            },
            { 
                type: 'quiz', question: "Hasil dari 10 % 3 adalah...",
                options: [{text:"3", c:false}, {text:"1", c:true}, {text:"0", c:false}], xp: 65
            },

            // --- BAB 4: OPERATOR PERBANDINGAN (125 XP, -1 Energi) ---
            { type: 'music', mode: 'santai' },
            { type: 'chapter', title: 'BAB 4', subtitle: 'Operator Perbandingan', xp_bonus: 125, energy_cost: 1 },
            { type: 'bg', src: bgRoom },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Operator ini membandingkan dua nilai dan menghasilkan True atau False." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Lebih besar (>), Lebih kecil (<), Sama dengan (==), dan Tidak sama dengan (!=)." },
            { type: 'user', text: "Berarti 5 > 3 hasilnya True?" },
            { type: 'npc', char: 'Renji', mood: 'Renji_Tersenyum.png', text: "Tepat sekali." },

            // --- KUIS 4 (125 XP, -1 Energi) ---
            { type: 'music', mode: 'tegang' },
            { type: 'chapter', title: 'KUIS 4', subtitle: 'Perbandingan', xp_bonus: 0, energy_cost: 1 },
            { 
                type: 'quiz', question: "Operator untuk mengecek kesamaan adalah...",
                options: [{text:"=", c:false}, {text:"==", c:true}, {text:"<=", c:false}], xp: 60
            },
            { 
                type: 'quiz', question: "Hasil dari 5 != 5 adalah...",
                options: [{text:"True", c:false}, {text:"False", c:true}, {text:"Error", c:false}], xp: 65
            },

            // --- BAB 5: OPERATOR LOGIKA (125 XP, -1 Energi) ---
            { type: 'music', mode: 'santai' },
            { type: 'chapter', title: 'BAB 5', subtitle: 'Operator Logika', xp_bonus: 125, energy_cost: 1 },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Operator logika: AND, OR, NOT." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "'AND' butuh kedua kondisi benar. 'OR' cukup salah satu. 'NOT' membalik nilai." },

            // --- KUIS 5 (125 XP, -1 Energi) ---
            { type: 'music', mode: 'tegang' },
            { type: 'chapter', title: 'KUIS 5', subtitle: 'Logika', xp_bonus: 0, energy_cost: 1 },
            { 
                type: 'quiz', question: "Operator yang menghasilkan True hanya jika kedua kondisi True adalah...",
                options: [{text:"or", c:false}, {text:"and", c:true}, {text:"not", c:false}], xp: 60
            },
            { 
                type: 'quiz', question: "Hasil dari True or False adalah...",
                options: [{text:"True", c:true}, {text:"False", c:false}], xp: 65
            },

            // --- BAB 6: STRING MANIPULATION (125 XP, -1 Energi) ---
            { type: 'music', mode: 'santai' },
            { type: 'chapter', title: 'BAB 6', subtitle: 'String Manipulation', xp_bonus: 125, energy_cost: 1 },
            { type: 'bg', src: bgLibrary },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Terakhir, manipulasi string. Kita bisa menggabungkan teks dengan tanda (+)." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Juga bisa membuat teks huruf besar semua dengan .upper() atau kecil semua dengan .lower()." },
            { type: 'user', text: "Jadi 'Halo'.upper() hasilnya 'HALO'?" },
            { type: 'npc', char: 'Renji', mood: 'Renji_Tersenyum.png', text: "Benar sekali! Kamu cepat belajar." },

            // --- KUIS 6 (125 XP, -1 Energi) ---
            { type: 'music', mode: 'tegang' },
            { type: 'chapter', title: 'KUIS 6', subtitle: 'String', xp_bonus: 0, energy_cost: 1 },
            { 
                type: 'quiz', question: "Operator untuk menggabungkan dua string adalah...",
                options: [{text:"*", c:false}, {text:"+", c:true}, {text:"&", c:false}], xp: 60
            },
            { 
                type: 'quiz', question: "Method untuk mengubah huruf menjadi kapital semua...",
                options: [{text:".lower()", c:false}, {text:".upper()", c:true}, {text:".capitalize()", c:false}], xp: 65
            },

            // --- UJIAN AKHIR (200 XP, -5 Energi) ---
            { type: 'chapter', title: 'UJIAN AKHIR', subtitle: 'Evaluasi Total', xp_bonus: 0, energy_cost: 5 },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Ini adalah ujian akhir. Total 200 XP. Fokuslah." },
            
            { 
                type: 'quiz', question: "Tipe data untuk bilangan bulat adalah...",
                options: [{text:"float", c:false}, {text:"int", c:true}, {text:"str", c:false}], xp: 50
            },
            { 
                type: 'quiz', question: "Manakah yang merupakan tipe data Boolean?",
                options: [{text:"'True'", c:false}, {text:"True", c:true}, {text:"1", c:false}], xp: 50
            },
            { 
                type: 'quiz', question: "Hasil dari 5 + 3 * 2 adalah...",
                options: [{text:"16", c:false}, {text:"11", c:true}, {text:"13", c:false}], xp: 50
            },
            { 
                type: 'quiz', question: "Manakah operator 'Tidak Sama Dengan'?",
                options: [{text:"==", c:false}, {text:"=", c:false}, {text:"!=", c:true}], xp: 50
            },

            // --- ENDING (Senang) ---
            { type: 'music', mode: 'senang' },
            { type: 'npc', char: 'Renji', mood: 'Renji_Tersenyum.png', text: "Luar biasa! Kamu sudah menguasai Tipe Data dan Operator." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Tersenyum.png', text: "Ini adalah bekal yang sangat kuat untuk materi logika selanjutnya." },
            { type: 'user', text: "Terima kasih! Aku siap untuk tantangan berikutnya." },
            
            { type: 'ending', title: 'SELESAI!', xp_total: 2000 }
        ];

        // ENGINE LOGIC
        let currentIndex = 0;

        function initGame() {
            document.getElementById('start-overlay').style.display = 'none';
            bgm.volume = 0.3;
            playBGM('santai');
            const savedIndex = localStorage.getItem(keyMaterial);
            if (savedIndex && parseInt(savedIndex) > 0 && parseInt(savedIndex) < storyScript.length - 1) {
                document.getElementById('resume-modal').style.display = 'flex';
            } else {
                startStory();
            }
        }

        function playBGM(type) {
            if (isMuted) return;
            let src = "";
            if (type === 'santai') src = audioPath + "bgm_santai.mp3";
            else if (type === 'tegang') src = audioPath + "bgm_tegang.mp3";
            else if (type === 'senang') src = audioPath + "bgm_senang.mp3";
            if (currentBgmSrc !== src) {
                currentBgmSrc = src;
                bgm.src = src;
                bgm.play().catch(e => console.log("Audio play error", e));
            }
        }

        function toggleAudio() {
            if (isMuted) {
                bgm.play(); isMuted = false;
                document.getElementById('icon-sound').style.opacity = 1;
            } else {
                bgm.pause(); isMuted = true;
                document.getElementById('icon-sound').style.opacity = 0.5;
            }
        }

        function saveProgressDB(idx = currentIndex, xp = 0) {
            fetch("{{ route('library.save_progress') }}", {
                method: "POST",
                headers: { 
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content 
                },
                body: JSON.stringify({ material_key: keyMaterial, current_index: idx, xp_gained: xp })
            });
        }

        function nextScript() {
            currentIndex++;
            localStorage.setItem(keyMaterial, currentIndex);
            
            saveProgressDB(currentIndex, 0); 
            
            if (currentIndex >= storyScript.length) {
                localStorage.removeItem(keyMaterial);
                return;
            }
            renderScene();
        }

        function renderScene() {
            const scene = storyScript[currentIndex];
            
            if (scene.type === 'music') { playBGM(scene.mode); nextScript(); return; }
            if (scene.type === 'bg') { document.getElementById('game-container').style.backgroundImage = `url('${scene.src}')`; nextScript(); return; }
            
            hideAllUI();

            if (scene.type === 'chapter') {
                if(scene.xp_bonus) totalXP += scene.xp_bonus;
                saveProgressDB(currentIndex, scene.xp_bonus || 0);

                document.getElementById('chapter-title').innerText = scene.title;
                document.querySelector('.chapter-subtitle').innerText = scene.subtitle;
                document.getElementById('chapter-overlay').style.display = 'flex';
                setTimeout(() => { document.getElementById('chapter-overlay').style.display = 'none'; nextScript(); }, 2500);
                return;
            }

            if (scene.type === 'ending') {
                document.getElementById('ending-overlay').style.display = 'flex';
                document.getElementById('total-score').innerText = "+" + totalXP + " XP";
                saveProgressDB(999, totalXP); // Final Save
                return;
            }

            if (scene.type === 'npc') {
                document.getElementById('npc-box').style.display = 'block';
                document.getElementById('char-name').innerText = scene.char;
                document.getElementById('char-name').style.backgroundColor = (scene.char === 'Renji') ? '#3b82f6' : '#ec4899';
                document.getElementById('dialog-text').innerText = scene.text;
                const charImg = document.getElementById('char-center');
                if (scene.mood) {
                    charImg.src = imgPath + scene.mood;
                    charImg.style.display = 'block';
                    charImg.classList.add('char-active');
                    charImg.classList.remove('char-inactive');
                }
            }

            if (scene.type === 'user') {
                document.getElementById('user-box').style.display = 'block';
                document.getElementById('user-text').innerText = scene.text;
                document.getElementById('char-center').classList.remove('char-active');
                document.getElementById('char-center').classList.add('char-inactive');
            }

            if (scene.type === 'quiz') {
                document.getElementById('char-center').style.display = 'none';
                document.getElementById('quiz-overlay').style.display = 'flex';
                document.getElementById('quiz-question').innerText = scene.question;
                
                // Set potensi XP untuk kuis ini
                currentQuizXP = scene.xp;
                document.getElementById('quiz-xp').innerText = "+" + currentQuizXP + " XP";

                const opts = document.getElementById('quiz-options');
                opts.innerHTML = '';
                
                scene.options.forEach(opt => {
                    const btn = document.createElement('div');
                    btn.className = 'quiz-btn';
                    btn.innerText = opt.text;
                    btn.onclick = () => {
                        if (opt.c) {
                            btn.classList.add('correct');
                            if(!isMuted) sfxCorrect.play();
                            
                            totalXP += currentQuizXP;
                            saveProgressDB(currentIndex, currentQuizXP); 

                            setTimeout(nextScript, 1000);
                        } else {
                            btn.classList.add('wrong');
                            if(!isMuted) sfxWrong.play();
                            showWrongPopup();
                        }
                    };
                    opts.appendChild(btn);
                });
            }
        }

        function showWrongPopup() {
            document.getElementById('wrong-popup').style.display = 'block';
            // Kurangi XP potensi jika salah (min 0)
            if(currentQuizXP > 5) currentQuizXP -= 5;
            document.getElementById('quiz-xp').innerText = "+" + currentQuizXP + " XP";
        }
        function closeWrongPopup() { document.getElementById('wrong-popup').style.display = 'none'; }
        
        function hideAllUI() {
            document.getElementById('npc-box').style.display = 'none';
            document.getElementById('user-box').style.display = 'none';
            document.getElementById('quiz-overlay').style.display = 'none';
        }
        function resumeGame() {
            currentIndex = parseInt(localStorage.getItem(keyMaterial));
            document.getElementById('resume-modal').style.display = 'none';
            renderScene();
        }
        function restartGame() {
            currentIndex = 0;
            totalXP = 0;
            localStorage.removeItem(keyMaterial);
            saveProgressDB(0, 0);
            document.getElementById('resume-modal').style.display = 'none';
            startStory();
        }
        function startStory() { renderScene(); }
        function confirmExit() { 
            localStorage.setItem(keyMaterial, currentIndex);
            window.location.href = "{{ route('library.python.pemula.tipe_data') }}";
        }
    </script>
</body>
</html>