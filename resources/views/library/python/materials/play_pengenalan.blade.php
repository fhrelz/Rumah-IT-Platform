<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Game Belajar Python - Pengenalan</title>
    <!-- CSRF Token untuk Save Progress -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* --- CORE STYLES --- */
        * { box-sizing: border-box; user-select: none; -webkit-tap-highlight-color: transparent; }
        body { margin: 0; padding: 0; background-color: #1a1a1a; font-family: 'Nunito', sans-serif; height: 100vh; display: flex; justify-content: center; align-items: center; overflow: hidden; }

        /* Frame HP di Desktop */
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

        /* --- KARAKTER (MEDIUM SHOT UPDATE) --- */
        .character-stage {
            position: absolute; bottom: 0; left: 0; width: 100%; height: 100%;
            display: flex; justify-content: center; align-items: flex-end;
            pointer-events: none; z-index: 10; overflow: hidden;
        }
        .char-img {
            /* MEDIUM SHOT: Perbesar gambar dan turunkan */
            width: 170%; /* Lebih besar agar terlihat Medium Shot */
            max-width: unset; 
            margin-bottom: -70%; /* Turunkan posisi agar fokus ke badan atas/wajah */
            filter: drop-shadow(0 0 10px rgba(255,255,255,0.2));
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275), opacity 0.2s, filter 0.2s;
            transform-origin: bottom center;
        }
        /* Efek bicara: Sedikit membesar dan terang */
        .char-active { transform: scale(1.02); filter: brightness(1.1) drop-shadow(0 0 15px rgba(255,255,255,0.3)); z-index: 2; opacity: 1; }
        /* Efek diam: Sedikit mengecil dan gelap */
        .char-inactive { transform: scale(0.98); filter: brightness(0.7) grayscale(0.2); z-index: 1; opacity: 0.9; }

        /* --- DIALOG BOX --- */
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
        
        /* --- USER BOX --- */
        .user-box {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            width: 90%; background: rgba(0, 0, 0, 0.9); color: white;
            border-radius: 20px; padding: 30px; border: 2px solid rgba(255,255,255,0.3);
            z-index: 25; text-align: center; cursor: pointer; display: none;
            backdrop-filter: blur(5px); animation: popIn 0.3s;
        }
        .user-text { font-size: 1.1rem; font-weight: 700; font-style: italic; }
        .user-label { font-size: 0.8rem; text-transform: uppercase; color: #d99028; font-weight: 900; margin-bottom: 10px; display: block; }

        /* --- KUIS UI --- */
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

        /* --- POPUP JAWABAN SALAH --- */
        .wrong-popup {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            background: white; padding: 30px; border-radius: 20px; text-align: center;
            box-shadow: 0 0 30px rgba(0,0,0,0.5); z-index: 100; display: none; width: 80%;
            border: 4px solid #ef4444; animation: shake 0.5s;
        }
        .wrong-title { color: #ef4444; font-size: 1.5rem; font-weight: 900; margin-bottom: 10px; }
        .wrong-desc { color: #666; margin-bottom: 20px; }
        .btn-retry { background: #ef4444; color: white; border: none; padding: 10px 25px; border-radius: 10px; font-weight: 800; cursor: pointer; }

        /* --- OVERLAYS --- */
        .chapter-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: #d99028; z-index: 100; display: none;
            flex-direction: column; justify-content: center; align-items: center; color: white;
            text-align: center; animation: fadeIn 0.5s;
        }
        .chapter-title { font-size: 2rem; font-weight: 900; margin: 0; text-transform: uppercase; }
        .chapter-subtitle { font-size: 1.1rem; margin-top: 10px; opacity: 0.9; }

        .btn-exit { position: absolute; top: 20px; right: 20px; background: rgba(0,0,0,0.4); border: 2px solid rgba(255,255,255,0.2); padding: 8px; border-radius: 50%; color: white; cursor: pointer; z-index: 50; }
        
        /* Start Overlay */
        .start-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.95); z-index: 300; display: flex; flex-direction: column; justify-content: center; align-items: center; color: white; text-align: center; }
        .btn-play-audio { background: #22c55e; color: white; border: none; padding: 15px 40px; border-radius: 50px; font-weight: 800; font-size: 1.2rem; cursor: pointer; box-shadow: 0 0 20px rgba(34, 197, 94, 0.5); animation: pulse 1.5s infinite; margin-top: 20px; }

        /* Audio Button */
        .btn-audio { position: absolute; top: 60px; right: 20px; background: rgba(0,0,0,0.4); border: 2px solid rgba(255,255,255,0.2); padding: 8px; border-radius: 50%; color: white; cursor: pointer; z-index: 50; }

        /* Ending Overlay */
        .ending-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: #fff; z-index: 70; display: none; flex-direction: column; justify-content: center; align-items: center; padding: 30px; text-align: center; }
        .end-title { font-size: 2rem; color: #d99028; font-weight: 900; margin-bottom: 20px; }
        .end-xp { font-size: 1.5rem; font-weight: 800; color: #f59e0b; margin-bottom: 40px; }
        .btn-finish { background: #d99028; color: white; padding: 15px 40px; border-radius: 50px; font-weight: 800; border: none; cursor: pointer; font-size: 1.1rem; box-shadow: 0 5px 15px rgba(217, 144, 40, 0.4); }

        /* Resume Modal */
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
            <h1 style="margin-bottom: 10px;">Pengenalan Python</h1>
            <p style="opacity: 0.8; font-size: 0.9rem;">7 Tahap • 500 XP</p>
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
            <div style="margin-top:15px; font-size:0.7rem; color:#ccc; font-weight:normal;">(Ketuk layar untuk lanjut)</div>
        </div>

        <!-- Kuis Overlay -->
        <div id="quiz-overlay" class="quiz-overlay">
            <div class="quiz-card">
                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <span style="font-weight: 800; color: #d99028; font-size: 1.2rem;">KUIS</span>
                    <span id="quiz-xp" style="font-size: 0.9rem; color: #666; font-weight: bold;">+25 XP</span>
                </div>
                <div id="quiz-question" class="quiz-question">...</div>
                <div id="quiz-options" class="quiz-options"></div>
            </div>
        </div>
        
        <!-- POPUP SALAH JAWABAN -->
        <div id="wrong-popup" class="wrong-popup">
            <div style="font-size: 3rem; margin-bottom: 10px;">❌</div>
            <div class="wrong-title">Jawaban Salah!</div>
            <p class="wrong-desc">Poin XP kamu berkurang -10.<br>Coba lagi ya!</p>
            <button class="btn-retry" onclick="closeWrongPopup()">COBA LAGI</button>
        </div>

        <!-- Chapter Overlay -->
        <div id="chapter-overlay" class="chapter-overlay">
            <h1 id="chapter-title" class="chapter-title">BAB 1</h1>
            <p id="chapter-subtitle" class="chapter-subtitle">Judul Materi</p>
        </div>
        
        <!-- Resume Modal -->
        <div id="resume-modal" class="resume-modal">
            <div class="resume-card">
                <h2 style="color:#333; margin-bottom:10px;">Lanjut Belajar?</h2>
                <p style="color:#666; font-size:0.9rem; margin-bottom:20px;">Kamu memiliki progres tersimpan.</p>
                <button class="btn-resume" onclick="resumeGame()">Lanjut dari Terakhir</button>
                <button class="btn-restart" onclick="restartGame()">Mulai dari Awal</button>
            </div>
        </div>

        <!-- Ending Screen -->
        <div id="ending-overlay" class="ending-overlay">
            <img src="{{ asset('assets/img/cat_laptop.png') }}" style="width: 120px; margin-bottom: 20px;">
            <div class="end-title">SELAMAT!</div>
            <p style="color: #666; margin-bottom: 5px;">Kamu telah menyelesaikan materi:</p>
            <h3 style="margin: 0 0 20px 0; color: #333;">Pengenalan Python</h3>
            <div class="end-xp" id="total-score">+XP</div>
            <button class="btn-finish" onclick="window.location.href='{{ route('library.python.pemula') }}'">KEMBALI KE MENU</button>
        </div>
    </div>

    <!-- SCRIPT LOGIC -->
    <script>
        const userName = "{{ Auth::user()->name }}";
        const keyMaterial = "python_pemula_pengenalan";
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

        // --- SKENARIO LENGKAP DARI PDF ---
        const storyScript = [
            // --- SCENE 1: Intro (Santai) ---
            { type: 'music', mode: 'santai' },
            { type: 'chapter', title: 'BAB 1', subtitle: 'Apa itu Python?' },
            { type: 'bg', src: bgRoom },
            
            { type: 'user', text: "Hah...? Ini di mana??!" },
            { type: 'npc', char: 'Renji', mood: 'Renji_Takut.png', text: "Whoa-tunggu dulu. Kamu... bukan NPC, kan?" },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Renji, tidak mungkin ada orang awam bisa muncul di Ruangan IT kita tanpa izin sistem." },
            { type: 'user', text: "Ruangan... apa? Aku cuma lagi baca materi kuliah, tiba-tiba semuanya jadi begini..." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Tidak ada yang perlu kau takutkan. Ini hanya ruangan kerja kami." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Tersenyum.png', text: "Perkenalkan, aku Renji. Dan gadis di sebelahku ini Yui." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Menghela_Nafas.png', text: "Siapa yang kau panggil gadis?" },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Mumpung kamu disini, " + userName + ", mau ikut belajar Python dengan kami?" },
            { type: 'user', text: "Yah, tidak ada pilihan lain. Aku ikut." },
            
            // Materi 1
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Python itu bahasa pemrograman interpretatif dan multiguna. Kode dijalankan langsung tanpa dikompilasi." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Filosofi utamanya adalah keterbacaan kode. Sintaksnya sederhana, jelas, dan tidak bertele-tele." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Dibuat oleh Guido van Rossum di Belanda pada awal 1990-an." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Tersenyum.png', text: "Dan bersifat open source. Ribuan pengembang ikut berkontribusi." },
            { type: 'user', text: "Kenapa banyak orang pakai Python?" },
            { type: 'npc', char: 'Renji', mood: 'Renji_Tersenyum.png', text: "Karena populer! Bisa buat web, AI, data mining, hingga robotika." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Selain itu, Python relatif lebih mudah dipelajari dibanding C, C++, atau Java." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Kesalahan kecil biasanya mudah dipahami. Python akan memberitahu apa yang salah." },
            { type: 'user', text: "Entah kenapa... dunia ini tidak terasa semenakutkan tadi." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Tersenyum.png', text: "Itu karena sekarang kamu tahu fondasinya." },
            
            // --- KUIS 1 (Tegang) ---
            { type: 'music', mode: 'tegang' },
            { type: 'chapter', title: 'KUIS 1', subtitle: 'Uji Pemahaman Dasar' },
            { 
                type: 'quiz', 
                question: "Python termasuk jenis bahasa pemrograman apa?",
                options: [{text:"Tingkat Rendah", c:false}, {text:"Interpretatif", c:true}, {text:"Markup", c:false}], xp: 25
            },
            { 
                type: 'quiz', 
                question: "Filosofi utama perancangan Python adalah...",
                options: [{text:"Keamanan", c:false}, {text:"Keterbacaan kode", c:true}, {text:"Kecepatan", c:false}], xp: 25
            },
            { 
                type: 'quiz', 
                question: "Siapa pencipta bahasa Python?",
                options: [{text:"James Gosling", c:false}, {text:"Guido van Rossum", c:true}, {text:"Elon Musk", c:false}], xp: 25
            },
            { 
                type: 'quiz', 
                question: "Python terinspirasi dari bahasa...",
                options: [{text:"Java", c:false}, {text:"ABC", c:true}, {text:"Pascal", c:false}], xp: 25
            },
            { 
                type: 'quiz', 
                question: "Salah satu alasan Python mudah dipelajari adalah...",
                options: [{text:"Sintaks sederhana", c:true}, {text:"Wajib paham hardware", c:false}, {text:"Tanpa library", c:false}], xp: 25
            },
            { 
                type: 'quiz', 
                question: "Python dapat digunakan untuk...",
                options: [{text:"Web & AI saja", c:false}, {text:"Robotika & Data", c:false}, {text:"Semua benar", c:true}], xp: 25
            },
            { 
                type: 'quiz', 
                question: "Kelemahan Python dibanding C++ adalah...",
                options: [{text:"Tidak open source", c:false}, {text:"Lebih lambat eksekusi", c:true}, {text:"Sulit dipelajari", c:false}], xp: 25
            },
            { 
                type: 'quiz', 
                question: "Kenapa kelemahan kecepatan Python sering diabaikan?",
                options: [{text:"Program kecil saja", c:false}, {text:"Hardware makin cepat", c:true}, {text:"Tidak ada solusi", c:false}], xp: 25
            },
            { 
                type: 'quiz', 
                question: "Python memiliki banyak library karena...",
                options: [{text:"Tertutup", c:false}, {text:"Satu pengembang", c:false}, {text:"Open source", c:true}], xp: 25
            },
            { 
                type: 'quiz', 
                question: "Python cocok untuk pemula karena...",
                options: [{text:"Fokus logika", c:true}, {text:"Cepat dikompilasi", c:false}, {text:"Tanpa aturan", c:false}], xp: 25
            },

            // --- SCENE 2: MATERI 2 (Cara Menjalankan) ---
            { type: 'music', mode: 'santai' },
            { type: 'chapter', title: 'BAB 2', subtitle: 'Cara Menjalankan Python' },
            { type: 'bg', src: bgLibrary },
            { type: 'user', text: "Oke, aku paham teorinya. Tapi bagaimana cara menjalankannya?" },
            { type: 'npc', char: 'Renji', mood: 'Renji_Tersenyum.png', text: "Pertanyaan bagus! Kita butuh dua hal: Python dan Text Editor." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Unduh Python di python.org dan Visual Studio Code (VS Code) sebagai editornya." },
            { type: 'user', text: "Kenapa harus dari situs resmi?" },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Keamanan dan kompatibilitas. Jangan ambil dari sumber tidak jelas." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Install keduanya. Lalu buka VS Code dan install ekstensi Python." },
            { type: 'user', text: "Kenapa perlu ekstensi?" },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Agar VS Code mengenali bahasa Python dan membantu mendeteksi error." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Supaya rapi, buat folder baru bernama Latihan_Python." },

            // --- KUIS 2 (Tegang) ---
            { type: 'music', mode: 'tegang' },
            { type: 'chapter', title: 'KUIS 2', subtitle: 'Persiapan Tools' },
            { 
                type: 'quiz', question: "Langkah pertama sebelum menjalankan Python adalah...",
                options: [{text:"Nulis kode", c:false}, {text:"Siapkan laptop & internet", c:true}, {text:"Install game", c:false}], xp: 25
            },
            { 
                type: 'quiz', question: "Di mana situs resmi untuk mengunduh Python?",
                options: [{text:"python.com", c:false}, {text:"python.org", c:true}, {text:"google.com", c:false}], xp: 25
            },
            { 
                type: 'quiz', question: "Apa fungsi ekstensi Python di VS Code?",
                options: [{text:"Agar keren", c:false}, {text:"Mendeteksi error", c:true}, {text:"Mempercepat PC", c:false}], xp: 25
            },
            { 
                type: 'quiz', question: "Ekstensi file untuk program Python adalah...",
                options: [{text:".txt", c:false}, {text:".py", c:true}, {text:".exe", c:false}], xp: 25
            },
            { 
                type: 'quiz', question: "Cara menjalankan kode di VS Code...",
                options: [{text:"Ctrl+S", c:false}, {text:"Tombol Run", c:true}, {text:"Tutup aplikasi", c:false}], xp: 25
            },

            // --- SCENE 3: MATERI 3 (Program Pertama) ---
            { type: 'music', mode: 'santai' },
            { type: 'chapter', title: 'BAB 3', subtitle: 'Program Pertama Python' },
            { type: 'bg', src: bgRoom },
            { type: 'npc', char: 'Renji', mood: 'Renji_Tersenyum.png', text: "Sekarang saatnya praktik! Buat file baru bernama latihan.py." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Ekstensi .py itu penting, itu penanda file Python." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Ketik kode ini: print('Hello World')" },
            { type: 'user', text: "Cuma itu? Sederhana sekali." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Tersenyum.png', text: "Itulah kelebihan Python. print() berfungsi menampilkan teks ke layar." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Tersenyum.png', text: "Simpan file, lalu tekan tombol Run di pojok kanan atas." },
            { type: 'user', text: "Wow! Muncul tulisan Hello World di bawah!" },
            { type: 'npc', char: 'Renji', mood: 'Renji_Tersenyum.png', text: "Ya. Itu program pertamamu." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Ini fondasi penting sebelum masuk ke logika." },

            // --- KUIS 3 (Tegang) ---
            { type: 'music', mode: 'tegang' },
            { type: 'chapter', title: 'KUIS 3', subtitle: 'Coding Pertama' },
            { 
                type: 'quiz', question: "Apa fungsi dari perintah print()?",
                options: [{text:"Menghapus file", c:false}, {text:"Menampilkan output", c:true}, {text:"Menyimpan data", c:false}], xp: 25
            },
            { 
                type: 'quiz', question: "Apa yang harus dilakukan setelah menulis kode?",
                options: [{text:"Matikan laptop", c:false}, {text:"Simpan file (Save)", c:true}, {text:"Hapus kode", c:false}], xp: 25
            },
            { 
                type: 'quiz', question: "Python bersifat case-sensitive, artinya...",
                options: [{text:"Huruf besar/kecil sama", c:false}, {text:"Huruf besar/kecil beda", c:true}], xp: 25
            },

            // --- UJIAN AKHIR ---
            { type: 'chapter', title: 'UJIAN AKHIR', subtitle: 'Evaluasi Total' },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Ini adalah ujian akhir. Total 10 soal dari semua materi. Fokuslah." },
            
            // 10 Soal Ujian (Recap)
            { type: 'quiz', question: "Python termasuk bahasa...", options: [{text:"Markup",c:false},{text:"Interpretatif",c:true},{text:"Low-level",c:false}], xp: 30 },
            { type: 'quiz', question: "Tujuan filosofi Python...", options: [{text:"Kecepatan",c:false},{text:"Keterbacaan",c:true},{text:"Rumit",c:false}], xp: 30 },
            { type: 'quiz', question: "Situs resmi Python...", options: [{text:"python.org",c:true},{text:"google.com",c:false}], xp: 30 },
            { type: 'quiz', question: "Pencipta Python...", options: [{text:"Guido van Rossum",c:true},{text:"James Gosling",c:false}], xp: 30 },
            { type: 'quiz', question: "Ekstensi file Python...", options: [{text:".py",c:true},{text:".txt",c:false}], xp: 30 },
            { type: 'quiz', question: "Fungsi ekstensi VS Code...", options: [{text:"Deteksi error",c:true},{text:"Hiasan",c:false}], xp: 30 },
            { type: 'quiz', question: "Kelebihan Python...", options: [{text:"Kode ringkas",c:true},{text:"Wajib kompilasi",c:false}], xp: 30 },
            { type: 'quiz', question: "Langkah awal belajar...", options: [{text:"Siapkan tools",c:true},{text:"Langsung coding",c:false}], xp: 30 },
            { type: 'quiz', question: "Python cocok untuk pemula karena...", options: [{text:"Sintaks mudah",c:true},{text:"Tanpa aturan",c:false}], xp: 30 },
            { type: 'quiz', question: "Cara jalankan program di VS Code...", options: [{text:"Tombol Run",c:true},{text:"Tutup app",c:false}], xp: 30 },

            // --- ENDING (Senang) ---
            { type: 'music', mode: 'senang' },
            { type: 'npc', char: 'Renji', mood: 'Renji_Tersenyum.png', text: "Bagus! Kamu sudah menyelesaikan seluruh materi Pengenalan." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Tersenyum.png', text: "Fondasimu sudah kuat. Kita lanjut ke materi berikutnya nanti." },
            { type: 'user', text: "Ternyata seru juga. Aku siap lanjut!" },
            
            { type: 'ending', title: 'SELESAI!', xp_total: 500 }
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
            saveProgressDB(currentIndex);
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
                            totalXP += scene.xp;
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
            totalXP -= 10;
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
            localStorage.removeItem(keyMaterial);
            saveProgressDB(0);
            document.getElementById('resume-modal').style.display = 'none';
            startStory();
        }
        function startStory() { renderScene(); }
        function confirmExit() { 
            localStorage.setItem(keyMaterial, currentIndex);
            window.location.href = "{{ route('library.python.pemula') }}";
        }
    </script>
</body>
</html>