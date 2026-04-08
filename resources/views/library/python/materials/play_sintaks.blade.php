<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Game Belajar Python - Sintaks Dasar</title>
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

        /* --- KARAKTER (MEDIUM SHOT) --- */
        .character-stage {
            position: absolute; bottom: 0; left: 0; width: 100%; height: 100%;
            display: flex; justify-content: center; align-items: flex-end;
            pointer-events: none; z-index: 10; overflow: hidden;
        }
        .char-img {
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
        .dialog-box { position: absolute; bottom: 25px; left: 15px; right: 15px; background: rgba(255, 255, 255, 0.95); border-radius: 15px; padding: 30px 20px 35px 20px; border: 3px solid #4a5568; box-shadow: 0 10px 20px rgba(0,0,0,0.3); z-index: 20; min-height: 150px; display: none; cursor: pointer; }
        .char-name-tag { position: absolute; top: -20px; left: 20px; padding: 5px 25px; border-radius: 15px; font-weight: 900; color: white; border: 2px solid white; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 4px 6px rgba(0,0,0,0.2); }
        .dialog-text { font-size: 1.05rem; color: #2d3748; line-height: 1.5; font-weight: 700; }
        
        .user-box { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 90%; background: rgba(0, 0, 0, 0.9); color: white; border-radius: 20px; padding: 30px; border: 2px solid rgba(255,255,255,0.3); z-index: 25; text-align: center; cursor: pointer; display: none; backdrop-filter: blur(5px); animation: popIn 0.3s; }
        .user-text { font-size: 1.1rem; font-weight: 700; font-style: italic; }
        .user-label { font-size: 0.8rem; text-transform: uppercase; color: #d99028; font-weight: 900; margin-bottom: 10px; display: block; }

        .quiz-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.95); z-index: 60; display: none; flex-direction: column; justify-content: center; padding: 20px; }
        .quiz-card { background: white; border-radius: 20px; padding: 25px; text-align: center; animation: slideUp 0.3s; width: 100%; max-width: 400px; margin: 0 auto; max-height: 80vh; overflow-y: auto; }
        .quiz-question { font-size: 1.1rem; font-weight: 800; color: #1f2937; margin-bottom: 20px; text-align: left; }
        .quiz-options { display: flex; flex-direction: column; gap: 10px; }
        .quiz-btn { background: #f3f4f6; border: 2px solid #e5e7eb; padding: 15px; border-radius: 12px; font-weight: 700; color: #4b5563; cursor: pointer; text-align: left; transition: 0.2s; position: relative; font-size: 0.95rem; }
        .quiz-btn:active { transform: scale(0.98); }
        .quiz-btn.correct { background: #dcfce7; border-color: #22c55e; color: #15803d; }
        .quiz-btn.wrong { background: #fee2e2; border-color: #ef4444; color: #b91c1c; }

        .wrong-popup { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 20px; text-align: center; box-shadow: 0 0 30px rgba(0,0,0,0.5); z-index: 100; display: none; width: 80%; border: 4px solid #ef4444; animation: shake 0.5s; }
        .wrong-title { color: #ef4444; font-size: 1.5rem; font-weight: 900; margin-bottom: 10px; }
        .wrong-desc { color: #666; margin-bottom: 20px; }
        .btn-retry { background: #ef4444; color: white; border: none; padding: 10px 25px; border-radius: 10px; font-weight: 800; cursor: pointer; margin-top: 15px; }

        .chapter-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: #d99028; z-index: 100; display: none; flex-direction: column; justify-content: center; align-items: center; color: white; text-align: center; animation: fadeIn 0.5s; }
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
            <h1 style="margin-bottom: 10px;">Sintaks Dasar Python</h1>
            <p style="opacity: 0.8; font-size: 0.9rem;">11 Tahap • Belajar Menulis Kode</p>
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
            <h3 style="margin: 0 0 20px 0; color: #333;">Sintaks Dasar Python</h3>
            <div class="end-xp" id="total-score">+XP</div>
            <button class="btn-finish" onclick="window.location.href='{{ route('library.python.pemula.sintaks') }}'">KEMBALI KE MENU</button>
        </div>
    </div>

    <!-- SCRIPT LOGIC -->
    <script>
        const userName = "{{ Auth::user()->name }}";
        const keyMaterial = "python_pemula_sintaks"; // Key unik untuk Sintaks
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

        // --- SKENARIO LENGKAP DARI PDF ---
        const storyScript = [
            // --- MATERI 1: PENULISAN KODE ---
            { type: 'music', mode: 'santai' },
            { type: 'chapter', title: 'BAB 1', subtitle: 'Penulisan Kode Python', xp: 25 },
            { type: 'bg', src: bgRoom },
            { type: 'user', text: "Aku penasaran, kenapa tampilan dari kode ini lebih cukup sederhana. Tidak terlalu ramai." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Memang begitu. Di sini kita fokus pada cara menulis kode Python dengan benar." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Python dikenal karena sintaksnya yang ringkas dan mudah dipahami. Itu bukan kebetulan." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Tersenyum.png', text: "Program Python biasanya jauh lebih pendek dibandingkan C atau C++." },
            { type: 'user', text: "Kenapa bisa begitu?" },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Karena Python menghilangkan banyak elemen yang tidak perlu." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Pertama, Python membaca kode dari atas ke bawah. Urutan baris itu penting." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Setiap baris biasanya hanya berisi satu statemen atau perintah." },
            { type: 'user', text: "Jadi satu baris, satu aksi?" },
            { type: 'npc', char: 'Yui', mood: 'Yui_Tersenyum.png', text: "Tepat." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Di Python, kamu tidak perlu menambahkan tanda titik koma di akhir baris." },
            { type: 'user', text: "Serius? Tidak ada ';' sama sekali?" },
            { type: 'npc', char: 'Yui', mood: 'Yui_Menghela_Nafas.png', text: "Tidak. Python tidak membutuhkannya." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Tersenyum.png', text: "Itu salah satu alasan kodenya terlihat lebih bersih." },
            
            // --- KUIS 1 ---
            { type: 'music', mode: 'tegang' },
            { type: 'chapter', title: 'KUIS 1', subtitle: 'Penulisan Kode', xp: 0 },
            { 
                type: 'quiz', question: "Python membaca kode program dengan urutan...",
                options: [{text:"Dari bawah ke atas", c:false}, {text:"Secara acak", c:false}, {text:"Dari atas ke bawah", c:true}], xp: 50
            },
            { 
                type: 'quiz', question: "Tanda apa yang tidak diperlukan di akhir baris kode Python?",
                options: [{text:"Titik", c:false}, {text:"Titik koma (;)", c:true}, {text:"Petik", c:false}], xp: 50
            },
            { 
                type: 'quiz', question: "Dalam Python, satu baris biasanya berisi...",
                options: [{text:"Satu pernyataan", c:true}, {text:"Banyak pernyataan", c:false}, {text:"Tidak ada pernyataan", c:false}], xp: 50
            },

            // --- MATERI 2: ATURAN INDENTASI ---
            { type: 'music', mode: 'santai' },
            { type: 'chapter', title: 'BAB 2', subtitle: 'Aturan Indentasi', xp: 25 },
            { type: 'bg', src: bgLibrary },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Sekarang bagian yang sangat penting. Indentasi." },
            { type: 'user', text: "Indentasi? Spasi di awal baris?" },
            { type: 'npc', char: 'Yui', mood: 'Yui_Tersenyum.png', text: "Benar. Tidak ada tanda kurung kurawal {} seperti di C atau Java." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Blok program seperti if, loop, dan function wajib menggunakan indentasi." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Standar yang digunakan adalah 4 spasi." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Menghela_Nafas.png', text: "Jangan pernah mencampur spasi dan tab. Itu akan menyebabkan error." },

            // --- KUIS 2 ---
            { type: 'music', mode: 'tegang' },
            { type: 'chapter', title: 'KUIS 2', subtitle: 'Indentasi', xp: 0 },
            { 
                type: 'quiz', question: "Pengelompokan blok kode di Python dilakukan dengan...",
                options: [{text:"Kurung kurawal {}", c:false}, {text:"Indentasi", c:true}, {text:"Garis miring", c:false}], xp: 50
            },
            { 
                type: 'quiz', question: "Berapa jumlah spasi standar untuk indentasi?",
                options: [{text:"2", c:false}, {text:"4", c:true}, {text:"8", c:false}], xp: 50
            },

            // --- MATERI 3: KOMENTAR ---
            { type: 'music', mode: 'santai' },
            { type: 'chapter', title: 'BAB 3', subtitle: 'Komentar Python', xp: 25 },
            { type: 'bg', src: bgRoom },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Di Python, tanda pagar # digunakan untuk menandai komentar." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Komentar adalah bagian kode yang tidak diproses oleh komputer." },
            
            // --- KUIS 3 ---
            { type: 'quiz', question: "Simbol apa yang digunakan untuk komentar satu baris?", options: [{text:"//", c:false}, {text:"#", c:true}, {text:"/*", c:false}], xp: 50 },

            // --- MATERI 4: VARIABEL ---
            { type: 'music', mode: 'santai' },
            { type: 'chapter', title: 'BAB 4', subtitle: 'Variabel', xp: 25 },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Variabel adalah tempat menyimpan nilai. Python tidak butuh deklarasi tipe data." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Biasa.png', text: "Cukup ketik nama variabel, sama dengan, lalu nilainya." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Ingat, nama variabel case-sensitive (huruf besar/kecil dibedakan)." },

            // --- KUIS 4 ---
            { type: 'music', mode: 'tegang' },
            { type: 'chapter', title: 'KUIS 4', subtitle: 'Variabel', xp: 0 },
            { type: 'quiz', question: "Manakah nama variabel yang BENAR?", options: [{text:"1nilai", c:false}, {text:"nilai saya", c:false}, {text:"_nilai", c:true}], xp: 50 },

            // --- MATERI 5: INPUT & OUTPUT ---
            { type: 'music', mode: 'santai' },
            { type: 'chapter', title: 'BAB 5', subtitle: 'Input & Output', xp: 25 },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Untuk menampilkan hasil, pakai print()." },
            { type: 'npc', char: 'Renji', mood: 'Renji_Biasa.png', text: "Untuk menerima masukan dari pengguna, pakai input()." },
            { type: 'npc', char: 'Yui', mood: 'Yui_Menghela_Nafas.png', text: "Ingat, data dari input() selalu bertipe String. Harus diubah jika ingin jadi angka." },

            // --- KUIS 5 ---
            { type: 'quiz', question: "Fungsi untuk menerima masukan user adalah...", options: [{text:"scan()", c:false}, {text:"input()", c:true}, {text:"get()", c:false}], xp: 50 },
            { type: 'quiz', question: "Fungsi untuk menampilkan output adalah...", options: [{text:"show()", c:false}, {text:"print()", c:true}, {text:"out()", c:false}], xp: 50 },

            // --- UJIAN AKHIR ---
            { type: 'music', mode: 'tegang' },
            { type: 'chapter', title: 'UJIAN AKHIR', subtitle: 'Sintaks Dasar', xp: 0 },
            
            // 5 Soal Ujian Acak dari materi
            { type: 'quiz', question: "Fungsi int() digunakan untuk...", options: [{text:"Tampilkan teks", c:false}, {text:"Ubah ke integer", c:true}], xp: 30 },
            { type: 'quiz', question: "Tipe data hasil input() defaultnya adalah...", options: [{text:"String", c:true}, {text:"Integer", c:false}], xp: 30 },
            { type: 'quiz', question: "Apa itu komentar?", options: [{text:"Kode error", c:false}, {text:"Catatan programmer", c:true}], xp: 30 },
            { type: 'quiz', question: "Python menggunakan apa untuk blok kode?", options: [{text:"Kurung kurawal", c:false}, {text:"Indentasi", c:true}], xp: 30 },
            { type: 'quiz', question: "Variabel 'Nama' dan 'nama' di Python adalah...", options: [{text:"Sama", c:false}, {text:"Berbeda", c:true}], xp: 30 },

            // --- ENDING ---
            { type: 'music', mode: 'senang' },
            { type: 'ending', title: 'SELESAI!', xp_total: 1000 }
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
            totalXP = 0;
            localStorage.removeItem(keyMaterial);
            saveProgressDB(0, 0);
            document.getElementById('resume-modal').style.display = 'none';
            startStory();
        }
        function startStory() { renderScene(); }
        function confirmExit() { 
            localStorage.setItem(keyMaterial, currentIndex);
            window.location.href = "{{ route('library.python.pemula.sintaks') }}";
        }
    </script>
</body>
</html>