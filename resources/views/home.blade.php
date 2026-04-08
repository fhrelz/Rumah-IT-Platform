@extends('layouts.app')

@section('content')
<!-- Layar 5: Home Screen (Lobby) -->
<div id="home-screen" class="screen">
    <header class="home-header">
        <div class="user-profile">
            <div class="profile-pic">
                <!-- Foto Profil Dinamis -->
                @if(Auth::user()->avatar)
                    <img src="{{ asset('storage/avatars/' . Auth::user()->avatar) }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 4c1.93 0 3.5 1.57 3.5 3.5S13.93 13 12 13s-3.5-1.57-3.5-3.5S10.07 6 12 6zm0 14c-2.03 0-4.43-.82-6.14-2.88C7.55 15.8 9.68 15 12 15s4.45.8 6.14 2.12C16.43 19.18 14.03 20 12 20z"></path></svg>
                @endif
            </div>
            <div class="user-info">
                <span class="welcome-text">Selamat Belajar!</span>
                <span id="home-username" class="username-text">{{ Auth::user()->name }}</span>
            </div>
        </div>
        <div class="user-status">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="16" height="16"><path d="M10.08 10.86c.05-.33.16-.62.3-.87s.34-.46.59-.62c.24-.16.54-.28.88-.34.34-.07.72-.1 1.13-.1.42 0 .8.03 1.15.1.35.07.65.18.9.34.25.16.45.37.6.62s.25.54.3.87c.06.33.09.7.09 1.11s-.03.78-.09 1.11c-.05.33-.16.62-.3.87s-.34.46-.59.62c-.25.16-.55.28-.9.34-.35.07-.73.1-1.15.1s-.8-.03-1.13-.1c-.34-.07-.64-.18-.88-.34c-.24-.16-.45-.37-.59-.62s-.25-.54-.3-.87c-.06-.33-.09-.7-.09-1.11s.03-.78.09-1.11zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm3.31 15.08c-.73.5-1.52.88-2.38 1.12c-.86.24-1.76.36-2.69.36s-1.83-.12-2.69-.36c-.86-.24-1.65-.62-2.38-1.12C4.42 16.3 4 15.22 4 14c0-1.4.6-2.6 1.5-3.48c.91-.88 2.1-1.32 3.5-1.32c.55 0 1.08.08 1.58.24c.5.16.96.4 1.38.72c.42.32.79.72 1.11 1.2c.32.48.56 1.02.72 1.62c.2.6.3 1.25.3 1.94c0 1.22-.42 2.3-1.25 3.16z"></path></svg>
            <span>FREE</span>
        </div>
    </header>

    <main class="home-content">
        <!-- Peringkat Teratas -->
        <section class="rank-card">
            <span class="rank-title">Peringkat Teratas Minggu Ini</span>
            <div class="rank-details">
                <div class="profile-pic large">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 4c1.93 0 3.5 1.57 3.5 3.5S13.93 13 12 13s-3.5-1.57-3.5-3.5S10.07 6 12 6zm0 14c-2.03 0-4.43-.82-6.14-2.88C7.55 15.8 9.68 15 12 15s4.45.8 6.14 2.12C16.43 19.18 14.03 20 12 20z"></path></svg>
                </div>
                <div class="rank-info">
                    <span class="rank-number">Rank 1</span>
                    <span class="rank-points">🔥 1234 Skill Points</span>
                </div>
                <div class="rank-crown">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm14 3c0 .55-.45 1-1 1H6c-.55 0-1-.45-1-1v-1h14v1z"></path></svg>
                </div>
            </div>
        </section>

        <!-- Menu Aksi (DIPERBAIKI: Menggunakan tag <a> agar bisa diklik) -->
        <section class="action-menu">
            <!-- Tombol Ayo Belajar -->
            <a href="{{ route('onboarding.step1') }}" class="action-button" style="text-decoration: none;">
                <div class="action-icon orange">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="24" height="24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"></path></svg>
                </div>
                <span>Ayo Belajar!</span>
            </a>
            
            <!-- Tombol Perpustakaan -->
            <a href="{{ route('library.index') }}" class="action-button" style="text-decoration: none;">
                <div class="action-icon green">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="24" height="24"><path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z"></path></svg>
                </div>
                <span>Perpustakaan</span>
            </a>

            <!-- Tombol Papan Peringkat -->
            <a href="{{ route('leaderboard.index') }}" class="action-button" style="text-decoration: none;">
                <div class="action-icon blue">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="24" height="24"><path d="M6 20h4v-6H6v6zm6 0h4v-8h-4v8zm6 0h4v-4h-4v4zM6 12h4V8H6v4zm6-2h4V4h-4v6zm6-4v2h4V6h-4z"></path></svg>
                </div>
                <span>Papan Peringkat</span>
            </a>
        </section>

        <!-- Tantangan Harian -->
        <section class="daily-challenge">
            <h2>Tantangan Harian</h2>
            <div class="challenge-item">
                <label>Belajar Selama 5 Menit</label>
                <div class="progress-bar">
                    <div class="progress" style="width: 80%;"></div>
                </div>
                <span>0/5</span>
                <div class="check-mark checked">✔</div>
            </div>
            <div class="challenge-item">
                <label>Selesaikan 1 Materi</label>
                <div class="progress-bar">
                    <div class="progress" style="width: 0%;"></div>
                </div>
                <span>0/1</span>
                <div class="check-mark">✔</div>
            </div>
        </section>

        <!-- Lanjutkan Materi -->
        <section class="continue-learning">
            <h2>Lanjutkan Materi</h2>
            <div class="empty-state">
                Belum ada materi yang dipelajari
            </div>
        </section>
    </main>

    <!-- Navigasi Bawah -->
    @include('layouts.navigation')
</div>
@endsection