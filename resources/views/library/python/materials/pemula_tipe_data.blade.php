@extends('layouts.app')

@section('content')
<div class="material-layout pemula-theme">
    <!-- Header -->
    <header class="material-header">
        <div class="header-inner">
            <a href="{{ route('library.python.pemula') }}" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" width="24" height="24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <div class="header-info">
                <h1>Tipe Data & Operator</h1>
                <span class="level-badge">Level Pemula</span>
            </div>
            <div class="step-indicator">Total 13 Bagian</div>
        </div>
    </header>

    <main class="material-container">
        <!-- Maskot -->
        <section class="mascot-header">
            <div class="speech-bubble-wrapper">
                <div class="speech-bubble">
                    <p>Siap untuk belajar tentang jenis-jenis data di Python? Selesaikan 13 tahap ini untuk mendapatkan XP besar!</p>
                </div>
                <div class="bubble-arrow"></div>
            </div>
            <div class="mascot-wrapper">
                <img src="{{ asset('assets/img/cat_laptop.png') }}" onerror="this.src='https://placehold.co/150x150/transparent/6b7280?text=Mascot'" alt="Mascot">
            </div>
        </section>

        <!-- Tombol Utama Mulai Game -->
        <div class="start-game-section">
            <!-- Mengarah ke Game Tipe Data -->
            <button class="btn-main-start" onclick="window.location.href='{{ route('library.python.pemula.tipe_data.play') }}'">
                <span class="icon-play">▶</span>
                <span>
                    @if(isset($currentProgress) && $currentProgress > 0)
                        LANJUTKAN PETUALANGAN
                    @else
                        MULAI PETUALANGAN
                    @endif
                </span>
            </button>
            <p class="start-note">Progress tersimpan otomatis.</p>
        </div>

        <!-- Roadmap Visual -->
        <div class="roadmap-list locked-mode">
            <div class="roadmap-line"></div>
            
            @php
                $progress = $currentProgress ?? 0;
                
                // Threshold disesuaikan dengan urutan skrip game play_tipe_data.blade.php
                // Angka ini estimasi index script di mana setiap babak dimulai
                $steps = [
                    ['title' => 'Tipe Data Dasar', 'type' => 'lesson', 'threshold' => 0],
                    ['title' => 'Kuis 1', 'type' => 'quiz', 'threshold' => 15],
                    ['title' => 'Konversi Tipe Data', 'type' => 'lesson', 'threshold' => 20],
                    ['title' => 'Kuis 2', 'type' => 'quiz', 'threshold' => 28],
                    ['title' => 'Operator Aritmatika', 'type' => 'lesson', 'threshold' => 33],
                    ['title' => 'Kuis 3', 'type' => 'quiz', 'threshold' => 40],
                    ['title' => 'Operator Perbandingan', 'type' => 'lesson', 'threshold' => 45],
                    ['title' => 'Kuis 4', 'type' => 'quiz', 'threshold' => 52],
                    ['title' => 'Operator Logika', 'type' => 'lesson', 'threshold' => 57],
                    ['title' => 'Kuis 5', 'type' => 'quiz', 'threshold' => 62],
                    ['title' => 'String Manipulation', 'type' => 'lesson', 'threshold' => 67],
                    ['title' => 'Kuis 6', 'type' => 'quiz', 'threshold' => 74],
                    ['title' => 'Ujian Akhir', 'type' => 'exam', 'threshold' => 80],
                ];
            @endphp

            @foreach($steps as $index => $step)
                @php
                    $status = 'locked';
                    // Logika Status:
                    // 1. Jika progress >= threshold langkah ini -> ACTIVE (Sedang Berjalan/Bisa Dimulai)
                    // 2. Jika progress >= threshold langkah BERIKUTNYA -> FINISHED (Sudah Lewat)
                    
                    if ($progress >= $step['threshold']) {
                        $status = 'active';
                    }
                    if (isset($steps[$index + 1]) && $progress >= $steps[$index + 1]['threshold']) {
                        $status = 'finished';
                    }
                    // Khusus langkah terakhir jika tamat
                    if ($index == count($steps) - 1 && $progress >= 999) {
                        $status = 'finished';
                    }
                @endphp

                <div class="roadmap-step {{ $status }}">
                    <div class="step-node">
                        @if($step['type'] == 'quiz') Q 
                        @elseif($step['type'] == 'exam') ★ 
                        @else {{ $index + 1 }} 
                        @endif
                    </div>
                    
                    <div class="step-card">
                        <div class="card-text">
                            <h3>{{ $step['title'] }}</h3>
                            <div class="card-type">{{ strtoupper($step['type']) }}</div>
                        </div>
                        <div class="card-status">
                            @if($status == 'finished')
                                <span style="color: #22c55e;">✔ Selesai</span>
                            @elseif($status == 'active')
                                <span style="color: #d99028;">▶ Aktif</span>
                            @else
                                <span style="color: #94a3b8;">🔒 Terkunci</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <footer class="material-footer-nav">
        <button class="btn-back-list" onclick="window.location.href='{{ route('library.python.pemula') }}'">KEMBALI KE DAFTAR</button>
    </footer>
</div>

<style>
    :root { --color-pemula: #d99028; --bg-main: #F3F6FA; --white: #ffffff; }

    /* Layout Utama dengan Scroll Fix */
    html, body { height: 100%; overflow-y: auto; -webkit-overflow-scrolling: touch; }
    .material-layout { background-color: var(--bg-main); min-height: 100vh; display: flex; flex-direction: column; font-family: 'Nunito', sans-serif; padding-bottom: 90px; overflow-x: hidden; }
    
    .material-header { background-color: var(--white); padding: 1rem; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 10px rgba(0,0,0,0.05); width: 100%; }
    .header-inner { display: flex; align-items: center; gap: 1rem; max-width: 600px; margin: 0 auto; }
    .btn-back { color: #1f2937; flex-shrink: 0; }
    .header-info h1 { font-size: 1rem; font-weight: 800; margin: 0; color: #111; }
    .level-badge { font-size: 0.7rem; font-weight: 700; color: var(--color-pemula); text-transform: uppercase; }
    .step-indicator { font-size: 0.75rem; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 4px 8px; border-radius: 8px; margin-left: auto; white-space: nowrap; }

    .material-container { flex-grow: 1; padding: 1.5rem; width: 100%; max-width: 600px; margin: 0 auto; box-sizing: border-box; }
    
    .mascot-header { display: flex; flex-direction: column; align-items: center; margin-bottom: 2rem; width: 100%; }
    .speech-bubble { background: var(--white); padding: 1rem; border-radius: 16px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); text-align: center; border: 1px solid #e2e8f0; font-size: 0.9rem; width: 100%; }
    .bubble-arrow { width: 0; height: 0; border-left: 10px solid transparent; border-right: 10px solid transparent; border-top: 10px solid var(--white); margin: -1px auto 0; position: relative; z-index: 2; }
    .mascot-wrapper img { width: 120px; max-width: 100%; }

    .start-game-section { text-align: center; margin-bottom: 2rem; width: 100%; }
    .btn-main-start { background: linear-gradient(135deg, #d99028 0%, #b45309 100%); color: white; border: none; padding: 1rem; width: 100%; border-radius: 14px; font-weight: 800; font-size: 1rem; cursor: pointer; box-shadow: 0 4px 10px rgba(217, 144, 40, 0.3); display: flex; align-items: center; justify-content: center; gap: 10px; transition: transform 0.1s; }
    .btn-main-start:active { transform: scale(0.98); }
    .start-note { font-size: 0.75rem; color: #64748b; margin-top: 8px; }

    .roadmap-list { position: relative; padding-left: 2.5rem; width: 100%; }
    .roadmap-line { position: absolute; left: 1rem; top: 1rem; bottom: 0; width: 3px; background: #e2e8f0; }
    .roadmap-step { position: relative; margin-bottom: 1rem; width: 100%; }
    
    .step-node { position: absolute; left: -2.6rem; width: 2.2rem; height: 2.2rem; background: var(--white); border: 3px solid #e2e8f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.8rem; color: #cbd5e1; z-index: 2; }
    
    .step-card { background: var(--white); padding: 1rem; border-radius: 14px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.03); width: 100%; border: 1px solid transparent; }
    
    .card-text h3 { margin: 0; font-size: 0.9rem; font-weight: 700; color: #1f2937; }
    .card-type { font-size: 0.65rem; font-weight: 700; color: #94a3b8; margin-top: 2px; }
    .card-status { font-size: 0.7rem; font-weight: 700; }

    .roadmap-step.active .step-node { border-color: var(--color-pemula); color: var(--color-pemula); background: white; transform: scale(1.1); }
    .roadmap-step.active .step-card { border-color: var(--color-pemula); box-shadow: 0 4px 12px rgba(217, 144, 40, 0.1); }
    .roadmap-step.finished .step-node { background-color: #22c55e; border-color: #22c55e; color: white; }
    .roadmap-step.locked { opacity: 0.6; filter: grayscale(1); }

    .material-footer-nav { position: fixed; bottom: 0; left: 0; width: 100%; background: var(--white); padding: 1rem; border-top: 1px solid #edf2f7; display: flex; justify-content: center; z-index: 100; box-shadow: 0 -2px 10px rgba(0,0,0,0.02); }
    .btn-back-list { width: 100%; max-width: 600px; background-color: #1f2937; color: white; padding: 0.9rem; border-radius: 12px; border: none; font-weight: 700; cursor: pointer; }
</style>
@endsection