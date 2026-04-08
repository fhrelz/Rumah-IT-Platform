@extends('layouts.app')

@section('content')
<div class="screen-wrapper">
    
    <!-- HEADER: Sesuai Desain Python Header -->
    <header class="difficulty-header">
        <div class="header-container">
            <a href="{{ route('library.index') }}" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" width="28" height="28">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <div class="header-main-info">
                <div class="header-title-row">
                    <h1 class="lang-title">Python</h1>
                    <div class="lang-logo">Py</div>
                </div>
                <!-- Bar Progres Global di Header -->
                <div class="global-progress-container">
                    <div class="progress-track">
                        <div class="progress-bar" style="width: 0%;"></div>
                    </div>
                    <span class="progress-label">0%</span>
                </div>
            </div>
        </div>
    </header>

    <main class="difficulty-content">
        <h2 class="section-title">Tingkat Kesulitan</h2>

        <!-- GRID LEVEL CARDS -->
        <div class="level-grid">
            
            <!-- 1. LEVEL PEMULA -->
            <div class="level-card" id="card-pemula" onclick="selectLevel('pemula')">
                <div class="level-card-header">
                    <div class="level-icon-wrapper pemula">
                        <span class="emoji-icon">👶</span>
                    </div>
                    <div class="level-text-main">
                        <h3>Level Pemula</h3>
                        <p class="completion-status">0 dari 3 telah diselesaikan</p>
                    </div>
                    <div class="selection-indicator"></div>
                </div>
                
                <!-- Info Desk (Summary) -->
                <div id="desk-pemula" class="level-desk">
                    <div class="desk-content">
                        <h4>Materi yang akan dipelajari:</h4>
                        <ul>
                            <li>Pengenalan Python</li>
                            <li>Sintaks Dasar Python</li>
                            <li>Tipe Data & Operator</li>
                        </ul>
                        <a href="{{ route('library.python.pemula') }}" class="btn-mulai">MULAI</a>
                    </div>
                </div>
            </div>

            <!-- 2. LEVEL MENENGAH -->
            <div class="level-card" id="card-menengah" onclick="selectLevel('menengah')">
                <div class="level-card-header">
                    <div class="level-icon-wrapper menengah">
                        <span class="emoji-icon">🐍</span>
                    </div>
                    <div class="level-text-main">
                        <h3>Level Menengah</h3>
                        <p class="completion-status">0 dari 5 telah diselesaikan</p>
                    </div>
                    <div class="selection-indicator"></div>
                </div>

                <div id="desk-menengah" class="level-desk">
                    <div class="desk-content">
                        <h4>Materi yang akan dipelajari:</h4>
                        <ul>
                            <li>Percabangan If Else</li>
                            <li>Perulangan (Loops)</li>
                            <li>List & Tuple</li>
                            <li>Fungsi (Function)</li>
                            <li>Modul & Exception</li>
                        </ul>
                        <a href="{{ route('library.python.menengah') }}" class="btn-mulai">MULAI</a>
                    </div>
                </div>
            </div>

            <!-- 3. LEVEL AHLI -->
            <div class="level-card" id="card-ahli" onclick="selectLevel('ahli')">
                <div class="level-card-header">
                    <div class="level-icon-wrapper ahli">
                        <span class="emoji-icon">🎓</span>
                    </div>
                    <div class="level-text-main">
                        <h3>Level Ahli / Pakar</h3>
                        <p class="completion-status">0 dari 2 telah diselesaikan</p>
                    </div>
                    <div class="selection-indicator"></div>
                </div>

                <div id="desk-ahli" class="level-desk">
                    <div class="desk-content">
                        <h4>Materi yang akan dipelajari:</h4>
                        <ul>
                            <li>Matrix & Library</li>
                            <li>Analisis Materi</li>
                        </ul>
                        <a href="{{ route('library.python.ahli') }}" class="btn-mulai">MULAI</a>
                    </div>
                </div>
            </div>

        </div>
    </main>

    @include('layouts.navigation')
</div>

<script>
    function selectLevel(id) {
        // Hapus kelas aktif dari semua kartu
        document.querySelectorAll('.level-card').forEach(card => {
            card.classList.remove('active');
        });

        // Tambah kelas aktif ke kartu yang dipilih
        const selectedCard = document.getElementById('card-' + id);
        selectedCard.classList.add('active');

        // Scroll halus ke kartu yang dibuka (opsional untuk mobile)
        if (window.innerWidth < 768) {
            selectedCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
</script>

<style>
    /* RESET & BASE */
    .screen-wrapper {
        background-color: #F3F6FA;
        min-height: 100vh;
        width: 100%;
        display: flex;
        flex-direction: column;
        overflow-x: hidden;
    }

    /* HEADER STYLING */
    .difficulty-header {
        background-color: #d99028; /* Warna Orange Kecoklatan Sesuai Desain */
        color: white;
        padding: 30px 20px 20px 20px;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .header-container {
        display: flex;
        align-items: center;
        gap: 20px;
        max-width: 900px;
        margin: 0 auto;
        width: 100%;
    }

    .btn-back {
        color: white;
        text-decoration: none;
        display: flex;
        flex-shrink: 0;
    }

    .header-main-info {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .header-title-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .lang-title {
        font-size: 1.4rem;
        font-weight: 800;
        margin: 0;
    }

    .lang-logo {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.25);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        font-size: 1rem;
    }

    .global-progress-container {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .progress-track {
        flex-grow: 1;
        height: 8px;
        background: rgba(255, 255, 255, 0.3);
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-bar {
        height: 100%;
        background: white;
        border-radius: 4px;
    }

    .progress-label {
        font-size: 0.85rem;
        font-weight: 700;
        min-width: 30px;
    }

    /* MAIN CONTENT */
    .difficulty-content {
        padding: 25px 20px 100px 20px;
        max-width: 900px;
        margin: 0 auto;
        width: 100%;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 900;
        color: #1f2937;
        margin-bottom: 25px;
    }

    /* CARDS GRID */
    .level-grid {
        display: grid;
        grid-template-columns: 1fr; /* Default mobile 1 kolom */
        gap: 15px;
    }

    .level-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        overflow: hidden;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .level-card.active {
        border-color: #d99028;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(217, 144, 40, 0.1);
    }

    .level-card-header {
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 18px;
        position: relative;
    }

    .level-icon-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .pemula { background-color: #E0F2FE; }
    .menengah { background-color: #FEF3C7; }
    .ahli { background-color: #DCFCE7; }

    .emoji-icon { font-size: 2rem; }

    .level-text-main { flex-grow: 1; }
    .level-text-main h3 { margin: 0; font-size: 1.2rem; font-weight: 800; color: #111; }
    .completion-status { margin: 4px 0 0 0; font-size: 0.85rem; color: #6b7280; font-weight: 500; }

    .selection-indicator {
        width: 20px;
        height: 20px;
        border: 2px solid #D1D5DB;
        border-radius: 50%;
        position: relative;
    }

    .level-card.active .selection-indicator {
        border-color: #d99028;
        background-color: #d99028;
    }

    .level-card.active .selection-indicator::after {
        content: '';
        position: absolute;
        width: 6px;
        height: 6px;
        background: white;
        border-radius: 50%;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    /* INFO DESK (Summary) ANIMATION */
    .level-desk {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease;
        background-color: #f9fafb;
    }

    .level-card.active .level-desk {
        max-height: 500px; /* Nilai besar agar bisa meluas sesuai konten */
    }

    .desk-content {
        padding: 5px 20px 20px 20px;
        border-top: 1px solid #edf2f7;
    }

    .desk-content h4 {
        margin: 15px 0 10px 0;
        font-size: 0.95rem;
        font-weight: 700;
        color: #374151;
    }

    .desk-content ul {
        margin: 0 0 20px 0;
        padding-left: 20px;
        list-style-type: disc;
    }

    .desk-content li {
        font-size: 0.9rem;
        color: #4b5563;
        margin-bottom: 6px;
        font-weight: 500;
    }

    .btn-mulai {
        display: block;
        width: 100%;
        background-color: #d99028;
        color: white;
        text-align: center;
        padding: 14px;
        border-radius: 14px;
        text-decoration: none;
        font-weight: 800;
        font-size: 1rem;
        transition: background 0.2s;
    }

    .btn-mulai:active { background-color: #c07d20; transform: scale(0.98); }

    /* RESPONSIVITAS */

    /* Tablet/Android Large (Lebar Layar > 600px) */
    @media (min-width: 600px) {
        .level-grid {
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .level-card {
            height: fit-content;
        }

        /* Saat di desktop, biarkan kartu melebar namun deskripsi tetap rapi */
        .level-card.active {
            grid-column: 1 / -1; /* Membuat kartu aktif mengambil baris penuh agar deskripsi terlihat jelas */
        }
    }

    /* Desktop (Layar > 1024px) */
    @media (min-width: 1024px) {
        .difficulty-content {
            padding-top: 40px;
        }
        
        .section-title {
            font-size: 2rem;
            text-align: center;
            margin-bottom: 40px;
        }

        .level-grid {
            grid-template-columns: repeat(3, 1fr); /* 3 Kolom sejajar di desktop */
            align-items: start;
        }

        /* Batalkan peluasan baris penuh di desktop agar tetap 3 kolom */
        .level-card.active {
            grid-column: auto; 
        }
    }
</style>
@endsection