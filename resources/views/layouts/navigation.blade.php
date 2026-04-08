<nav class="bottom-nav">
    <a href="{{ route('home') }}" class="nav-item {{ Route::is('home') ? 'active' : '' }}" style="text-decoration: none;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8h5z"></path></svg>
        <span>Home</span>
    </a>

    <a href="{{ route('library.index') }}" class="nav-item {{ Route::is('library.*') ? 'active' : '' }}" style="text-decoration: none;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM9 4h2v5l-1-1-1 1V4zm9 16H6V4h1v9l3-3 3 3V4h2v16z"></path></svg>
        <span>Perpustakaan</span>
    </a>
    
    <!-- TOMBOL FAB (+) -->
    <div style="position: relative; z-index: 50; margin-top: -20px;">
        <a href="{{ route('onboarding.step1') }}" 
           class="nav-fab" 
           style="display: flex; align-items: center; justify-content: center; text-decoration: none; cursor: pointer;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="pointer-events: none; width: 32px; height: 32px;">
                <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"></path>
            </svg>
        </a>
    </div>

    <a href="{{ route('leaderboard.index') }}" class="nav-item {{ Route::is('leaderboard.*') ? 'active' : '' }}" style="text-decoration: none;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M16 11V3H8v6H2v12h20V11h-6zM10 5h4v14h-4V5zM4 13h4v6H4v-6zm16 6h-4v-6h4v6z"></path></svg>
        <span>Papan Peringkat</span>
    </a>

    <!-- Menu Profil (Memicu Popup Logout jika di-klik sesuai deskripsi Setting/Keluar, tapi disini kita arahkan ke halaman Profil) -->
    <a href="{{ route('profile.index') }}" class="nav-item {{ Route::is('profile.*') ? 'active' : '' }}" style="text-decoration: none;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"></path></svg>
        <span>Profil</span>
    </a>
</nav>