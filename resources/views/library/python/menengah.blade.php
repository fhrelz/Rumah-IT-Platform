@extends('layouts.app')

@section('content')
<div class="material-layout menengah-theme">
    <header class="material-header">
        <div class="header-inner">
            <a href="{{ route('library.python.difficulty') }}" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" width="24" height="24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <div class="header-info">
                <h1>Materi Menengah</h1>
                <span class="level-badge">Level Menengah</span>
            </div>
            <img src="{{ asset('assets/img/python_logo.png') }}" onerror="this.src='https://placehold.co/40/transparent/white?text=Py'" style="width: 32px; height: 32px;">
        </div>
    </header>

    <main class="material-container">
        <section class="mascot-header">
            <div class="speech-bubble-wrapper">
                <div class="speech-bubble">
                    <p>Selamat datang di Level Menengah. Tantangan logika pemrograman menunggumu!</p>
                </div>
                <div class="bubble-arrow"></div>
            </div>
            <div class="mascot-wrapper">
                <img src="{{ asset('assets/img/cat_laptop.png') }}" onerror="this.src='https://placehold.co/150x150/transparent/6b7280?text=Mascot'" alt="Mascot">
            </div>
        </section>

        <!-- PROGRESS BAR LEVEL -->
        <div class="level-progress-card">
            <div class="progress-info">
                <span>Progress Level</span>
                <span class="progress-percent">0%</span>
            </div>
            <div class="progress-track">
                <div class="progress-fill" style="width: 0%;"></div>
            </div>
        </div>

        <h3 class="section-title">Materi Pembelajaran</h3>

        <div class="roadmap-list">
            <div class="roadmap-line"></div>
            
            <!-- Materi 1 -->
            <a href="{{ route('library.python.menengah.if_else') }}" class="materi-card">
                <div class="card-content">
                    <div class="m-icon-box" style="background-color: #E0F2FE;">🔀</div>
                    <div class="card-text">
                        <h4>Percabangan If Else</h4>
                        <div class="m-stats"><span class="stat-xp">🟡 150 XP</span></div>
                    </div>
                </div>
                <div class="card-action">▶</div>
            </a>

            <!-- Materi 2 -->
            <a href="{{ route('library.python.menengah.loops') }}" class="materi-card">
                <div class="card-content">
                    <div class="m-icon-box" style="background-color: #FEF3C7;">🔁</div>
                    <div class="card-text">
                        <h4>Perulangan (Loops)</h4>
                        <div class="m-stats"><span class="stat-xp">🟡 150 XP</span></div>
                    </div>
                </div>
                <div class="card-action">▶</div>
            </a>

            <!-- Materi 3 -->
            <a href="{{ route('library.python.menengah.list_tuple') }}" class="materi-card">
                <div class="card-content">
                    <div class="m-icon-box" style="background-color: #DCFCE7;">📋</div>
                    <div class="card-text">
                        <h4>List & Tuple</h4>
                        <div class="m-stats"><span class="stat-xp">🟡 150 XP</span></div>
                    </div>
                </div>
                <div class="card-action">▶</div>
            </a>

            <!-- Materi 4 -->
            <a href="{{ route('library.python.menengah.function') }}" class="materi-card">
                <div class="card-content">
                    <div class="m-icon-box" style="background-color: #E0E7FF;">🔧</div>
                    <div class="card-text">
                        <h4>Fungsi (Function)</h4>
                        <div class="m-stats"><span class="stat-xp">🟡 200 XP</span></div>
                    </div>
                </div>
                <div class="card-action">▶</div>
            </a>

            <!-- Materi 5 -->
            <a href="{{ route('library.python.menengah.modul') }}" class="materi-card">
                <div class="card-content">
                    <div class="m-icon-box" style="background-color: #F3E8FF;">📦</div>
                    <div class="card-text">
                        <h4>Modul & Exception</h4>
                        <div class="m-stats"><span class="stat-xp">🟡 200 XP</span></div>
                    </div>
                </div>
                <div class="card-action">▶</div>
            </a>
        </div>
    </main>

    <!-- Navigasi Bawah -->
    @include('layouts.navigation')
</div>

<!-- Menggunakan style yang sama dengan pemula, cukup ganti class theme -->
<style>
    /* Copy paste style dari pemula.blade.php jika perlu customisasi, tapi style inline CSS dari pemula.blade.php bisa dishare lewat file CSS eksternal jika mau.
       Untuk sekarang saya sertakan ulang style yang sama persis agar mandiri. */
    
    :root {
        --color-pemula: #d99028;
        --color-menengah: #eab308;
        --color-ahli: #1a4d2e;
        --bg-main: #F3F6FA;
        --white: #ffffff;
    }

    .material-layout { background-color: var(--bg-main); height: 100vh; display: flex; flex-direction: column; font-family: 'Inter', sans-serif; overflow-y: auto; overflow-x: hidden; -webkit-overflow-scrolling: touch; padding-bottom: 80px; }
    
    .menengah-theme { --current-color: var(--color-menengah); }

    .material-header { background-color: var(--white); padding: 1rem 1.5rem; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 15px rgba(0,0,0,0.05); border-bottom: 1px solid #edf2f7; width: 100%; flex-shrink: 0; }
    .header-inner { max-width: 800px; margin: 0 auto; display: flex; align-items: center; gap: 1rem; }
    .btn-back { color: #1f2937; text-decoration: none; display: flex; flex-shrink: 0; transition: transform 0.2s; }
    .btn-back:hover { transform: scale(1.1); }
    .header-info { flex-grow: 1; }
    .header-info h1 { font-size: 1rem; font-weight: 800; margin: 0; color: #111; line-height: 1.2; }
    .level-badge { font-size: 0.7rem; font-weight: 600; color: var(--current-color); text-transform: uppercase; letter-spacing: 0.5px; }

    .material-container { flex-grow: 1; width: 100%; max-width: 800px; margin: 0 auto; padding: 2rem 1.5rem 2rem 1.5rem; }

    .mascot-header { display: flex; flex-direction: column; align-items: center; margin-bottom: 2rem; width: 100%; }
    .speech-bubble-wrapper { width: 100%; max-width: 500px; position: relative; }
    .speech-bubble { background: var(--white); padding: 1.2rem 1.5rem; border-radius: 24px; box-shadow: 0 8px 25px rgba(0,0,0,0.04); border: 1px solid #EEF2F6; text-align: center; }
    .speech-bubble p { margin: 0; font-size: 0.95rem; color: #374151; line-height: 1.6; font-weight: 500; }
    .bubble-arrow { width: 0; height: 0; border-left: 12px solid transparent; border-right: 12px solid transparent; border-top: 12px solid var(--white); margin: -1px auto 0; position: relative; z-index: 2; }
    .mascot-wrapper img { width: clamp(110px, 25vw, 140px); height: auto; margin-top: -5px; }

    .level-progress-card { background: white; padding: 1.2rem; border-radius: 18px; margin-bottom: 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.02); border: 1px solid #EEF2F6; }
    .progress-info { display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-weight: 700; font-size: 0.85rem; color: #444; }
    .progress-percent { color: var(--current-color); }
    .progress-track { width: 100%; height: 8px; background: #E5E7EB; border-radius: 4px; overflow: hidden; }
    .progress-fill { height: 100%; background: var(--current-color); width: 0%; border-radius: 4px; }

    .section-title { font-size: 1.2rem; font-weight: 800; color: #111; margin-bottom: 1.5rem; }

    .roadmap-list { position: relative; padding-left: 1.5rem; display: flex; flex-direction: column; gap: 1rem; width: 100%; }
    .roadmap-line { position: absolute; left: 0px; top: 1rem; bottom: 1rem; width: 4px; background: #E2E8F0; border-radius: 10px; margin-left: 8px; }

    .materi-card { text-decoration: none; color: inherit; background: white; border-radius: 18px; padding: 1rem 1.2rem; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 12px rgba(0,0,0,0.03); position: relative; margin-left: 2rem; border: 1px solid transparent; transition: transform 0.2s ease; }
    .materi-card:active { transform: scale(0.98); background-color: #f8fafc; border-color: #d1d5db; }
    
    .materi-card::before { content: ''; position: absolute; left: -2.4rem; top: 50%; transform: translateY(-50%); width: 14px; height: 14px; background: #94a3b8; border-radius: 50%; border: 3px solid #F3F6FA; z-index: 2; }

    .card-content { display: flex; align-items: center; gap: 1rem; }
    .m-icon-box { width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; flex-shrink: 0; }
    .card-text h4 { margin: 0; font-size: 0.95rem; font-weight: 700; color: #1f2937; line-height: 1.3; }
    .m-stats { font-size: 0.75rem; margin-top: 4px; font-weight: 600; }
    .stat-xp { color: var(--current-color); }
    .card-action { color: var(--current-color); font-weight: bold; font-size: 1.1rem; }

    @media (min-width: 768px) {
        .material-container { padding-top: 3rem; }
        .roadmap-list { padding-left: 2rem; }
        .roadmap-line { margin-left: 12px; }
        .materi-card { margin-left: 3rem; }
        .materi-card::before { left: -3.3rem; width: 18px; height: 18px; border-width: 4px; }
    }
</style>
@endsection