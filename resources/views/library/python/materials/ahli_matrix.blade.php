@extends('layouts.app')

@section('content')
<div class="material-layout ahli-theme">
    <header class="material-header">
        <div class="header-inner">
            <a href="{{ route('library.python.ahli') }}" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" width="24" height="24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            </a>
            <div class="header-info">
                <h1>Matrix & Library</h1>
                <span class="level-badge">Level Ahli / Pakar</span>
            </div>
            <div class="step-indicator">1 / 13</div>
        </div>
    </header>

    <main class="material-container">
        <section class="mascot-header">
            <div class="speech-bubble-wrapper">
                <div class="speech-bubble">
                    <p>Selamat datang di puncak ilmu Python! Kuasai pengolahan data kompleks dengan <strong>Matrix</strong> dan <strong>Numpy</strong>.</p>
                </div>
                <div class="bubble-arrow"></div>
            </div>
            <div class="mascot-wrapper">
                <img src="{{ asset('assets/img/cat_laptop.png') }}" onerror="this.src='https://placehold.co/150x150/transparent/6b7280?text=Mascot'" alt="Mascot">
            </div>
        </section>

        <div class="roadmap-list">
            <div class="roadmap-line"></div>
            @php
                $steps = [
                    ['type' => 'lesson', 'title' => 'Array & Matrix', 'xp' => 125, 'energy' => 1, 'status' => 'active'],
                    ['type' => 'quiz', 'title' => 'Kuis 1', 'xp' => 125, 'energy' => 1, 'status' => 'locked'],
                    ['type' => 'lesson', 'title' => 'Library Numpy', 'xp' => 125, 'energy' => 1, 'status' => 'locked'],
                    ['type' => 'quiz', 'title' => 'Kuis 2', 'xp' => 125, 'energy' => 1, 'status' => 'locked'],
                    ['type' => 'lesson', 'title' => 'Membuat Array 1D & 2D', 'xp' => 125, 'energy' => 1, 'status' => 'locked'],
                    ['type' => 'quiz', 'title' => 'Kuis 3', 'xp' => 125, 'energy' => 1, 'status' => 'locked'],
                    ['type' => 'lesson', 'title' => 'Indexing & Slicing', 'xp' => 125, 'energy' => 1, 'status' => 'locked'],
                    ['type' => 'quiz', 'title' => 'Kuis 4', 'xp' => 125, 'energy' => 1, 'status' => 'locked'],
                    ['type' => 'lesson', 'title' => 'Matematika pada Array', 'xp' => 125, 'energy' => 1, 'status' => 'locked'],
                    ['type' => 'quiz', 'title' => 'Kuis 5', 'xp' => 125, 'energy' => 1, 'status' => 'locked'],
                    ['type' => 'lesson', 'title' => 'Penggabungan dan Pemisahan Matrix', 'xp' => 125, 'energy' => 1, 'status' => 'locked'],
                    ['type' => 'quiz', 'title' => 'Kuis Akhir', 'xp' => 125, 'energy' => 1, 'status' => 'locked'],
                    ['type' => 'exam', 'title' => 'UJIAN AKHIR', 'xp' => 125, 'energy' => 1, 'status' => 'locked'],
                ];
            @endphp

            @foreach($steps as $index => $step)
                <div class="roadmap-step {{ $step['status'] }}">
                    <div class="step-node">
                        @if($step['type'] == 'quiz') Q @elseif($step['type'] == 'exam') ★ @else {{ $index + 1 }} @endif
                    </div>
                    <div class="step-card {{ $step['type'] == 'exam' ? 'exam-special' : '' }}">
                        <div class="card-text">
                            <h3>{{ $step['title'] }}</h3>
                            <div class="card-stats">
                                <span class="stat-xp">🟡 +{{ $step['xp'] }} XP</span>
                                <span class="stat-energy">⚡ -{{ $step['energy'] }}</span>
                            </div>
                        </div>
                        <div class="card-action">
                            @if($step['status'] == 'active')
                                <button class="btn-start">MULAI</button>
                            @else
                                <span class="icon-lock">🔒</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <footer class="material-footer-nav">
        <button class="btn-back-list" onclick="window.location.href='{{ route('library.python.ahli') }}'">KEMBALI KE DAFTAR</button>
    </footer>
</div>

<style>
    :root { --color-pemula: #d99028; --color-menengah: #eab308; --color-ahli: #1a4d2e; --bg-main: #F3F6FA; --white: #ffffff; }
    .material-layout { background-color: var(--bg-main); height: 100vh; display: flex; flex-direction: column; font-family: 'Inter', sans-serif; overflow-y: auto; overflow-x: hidden; -webkit-overflow-scrolling: touch; }
    .ahli-theme { --current-color: var(--color-ahli); }
    .material-header { background-color: var(--white); padding: 1rem 1.5rem; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 15px rgba(0,0,0,0.05); border-bottom: 1px solid #edf2f7; width: 100%; flex-shrink: 0; }
    .header-inner { max-width: 800px; margin: 0 auto; display: flex; align-items: center; gap: 1rem; }
    .btn-back { color: #1f2937; text-decoration: none; display: flex; flex-shrink: 0; }
    .header-info { flex-grow: 1; }
    .header-info h1 { font-size: 1rem; font-weight: 800; margin: 0; color: #111; }
    .level-badge { font-size: 0.7rem; font-weight: 600; color: var(--current-color); text-transform: uppercase; }
    .step-indicator { font-weight: 800; font-size: 0.8rem; color: #64748b; background: #f1f5f9; padding: 4px 10px; border-radius: 12px; }
    .material-container { flex-grow: 1; width: 100%; max-width: 800px; margin: 0 auto; padding: 2rem 1.5rem 8rem 1.5rem; }
    .mascot-header { display: flex; flex-direction: column; align-items: center; margin-bottom: 2.5rem; }
    .speech-bubble { background: var(--white); padding: 1.2rem 1.5rem; border-radius: 24px; box-shadow: 0 8px 25px rgba(0,0,0,0.04); border: 1px solid #EEF2F6; text-align: center; }
    .bubble-arrow { width: 0; height: 0; border-left: 12px solid transparent; border-right: 12px solid transparent; border-top: 12px solid var(--white); margin: -1px auto 0; position: relative; z-index: 2; }
    .mascot-wrapper img { width: clamp(110px, 25vw, 140px); height: auto; }
    .roadmap-list { position: relative; padding-left: 3.5rem; display: flex; flex-direction: column; gap: 1.5rem; }
    .roadmap-line { position: absolute; left: 1.45rem; top: 1rem; bottom: 1rem; width: 4px; background: #E2E8F0; border-radius: 10px; }
    .roadmap-step { position: relative; }
    .step-node { position: absolute; left: -3.3rem; width: 2.3rem; height: 2.3rem; background: var(--white); border: 3px solid #E2E8F0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.85rem; color: #94a3b8; z-index: 5; }
    .step-card { background: var(--white); padding: 1.2rem; border-radius: 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.02); border: 1px solid #EEF2F6; width: 100%; }
    .roadmap-step.active .step-node { border-color: var(--current-color); color: var(--current-color); }
    .roadmap-step.active .step-card { border-left: 5px solid var(--current-color); }
    .roadmap-step.locked { opacity: 0.6; }
    .card-text h3 { margin: 0; font-size: 0.95rem; font-weight: 700; }
    .card-stats { display: flex; gap: 0.8rem; margin-top: 0.4rem; font-size: 0.75rem; font-weight: 700; }
    .stat-xp { color: #f59e0b; }
    .stat-energy { color: #ef4444; }
    .exam-special { background: linear-gradient(135deg, #1f2937 0%, #111827 100%); color: white; border: none; }
    .exam-special h3 { color: white; }
    .btn-start { background-color: var(--current-color); color: white; border: none; padding: 0.6rem 1.2rem; border-radius: 12px; font-weight: 800; cursor: pointer; }
    .material-footer-nav { position: fixed; bottom: 0; left: 0; width: 100%; background: var(--white); padding: 1.2rem 1.5rem; border-top: 1px solid #edf2f7; display: flex; justify-content: center; z-index: 1000; }
    .btn-back-list { width: 100%; max-width: 500px; background-color: #1f2937; color: white; padding: 1.1rem; border-radius: 16px; border: none; font-weight: 800; }
</style>
@endsection