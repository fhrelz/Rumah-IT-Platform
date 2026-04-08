@extends('layouts.app')

@section('content')
<!-- Background Abu-abu terang sesuai gambar -->
<div class="screen" style="background-color: #F6F8FD; min-height: 100vh;">
    
    <!-- HEADER -->
    <!-- Posisi: Kiri (bukan tengah), Jarak: Renggang dari atas -->
    <div style="padding: 30px 25px 20px 25px; display: flex; align-items: center; gap: 15px;">
        <a href="{{ route('home') }}" style="color: #1F2937; text-decoration: none; display: flex; align-items: center;">
            <!-- Icon Panah Kiri Tipis tapi Jelas -->
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="26" height="26">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
        </a>
        <!-- Teks PENGATURAN: Uppercase, Bold, Hitam -->
        <h2 style="margin: 0; font-size: 1rem; font-weight: 800; color: #1F2937; text-transform: uppercase; letter-spacing: 0.5px;">PENGATURAN</h2>
    </div>

    <main class="home-content" style="padding: 10px 25px;">
        
        <!-- USER PROFILE CARD -->
        <!-- Layout: Horizontal (Avatar Kiri, Teks Kanan) -->
        <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 40px;">
            <!-- Avatar -->
            <div style="width: 70px; height: 70px; border-radius: 50%; overflow: hidden; background-color: #ddd; flex-shrink: 0; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                @if(Auth::user()->avatar)
                    <img src="{{ asset('storage/avatars/' . Auth::user()->avatar) }}?t={{ time() }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <!-- Default Avatar jika kosong -->
                    <div style="width: 100%; height: 100%; background: #6366f1; display: flex; align-items: center; justify-content: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="35" height="35" style="color: white;">
                            <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                        </svg>
                    </div>
                @endif
            </div>
            
            <!-- Info Teks -->
            <div style="display: flex; flex-direction: column; justify-content: center;">
                <h3 style="margin: 0; font-size: 1.25rem; font-weight: 800; color: #111; line-height: 1.2;">{{ Auth::user()->name }}</h3>
                <p style="margin: 2px 0 0 0; font-size: 0.85rem; color: #6B7280; font-weight: 400;">{{ Auth::user()->email }}</p>
            </div>
        </div>

        <!-- MENU LIST -->
        <!-- Layout: Vertical List dengan gap -->
        <div class="settings-list" style="display: flex; flex-direction: column; gap: 25px;">
            
            <!-- 1. Profil Saya -->
            <a href="{{ route('profile.account') }}" class="setting-item">
                <div class="icon-circle">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" /></svg>
                </div>
                <span>Profil Saya</span>
            </a>

            <!-- 2. Notifikasi -->
            <a href="#" class="setting-item">
                <div class="icon-circle">
                    <!-- Icon Lonceng -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path fill-rule="evenodd" d="M5.25 9a6.75 6.75 0 0113.5 0v.75c0 2.123.8 4.057 2.118 5.52a.75.75 0 01-.297 1.206c-1.544.57-3.16.99-4.831 1.243a3.75 3.75 0 11-7.48 0 24.585 24.585 0 01-4.831-1.244.75.75 0 01-.298-1.205A8.217 8.217 0 005.25 9.75V9zm4.502 8.9c.465 1.418 1.99 2.13 3.465.732a.75.75 0 01.996 0c1.474 1.398 3-1.025 2.195-2.528A19.728 19.728 0 0112 17.502a19.728 19.728 0 01-2.247-1.398z" clip-rule="evenodd" /></svg>
                </div>
                <span>Notifikasi</span>
            </a>

            <!-- 3. Visualisasi -->
            <a href="#" class="setting-item">
                <div class="icon-circle">
                    <!-- Icon Hati/Love sesuai gambar -->
                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z" /></svg>
                </div>
                <span>Visualisasi</span>
            </a>

            <!-- 4. Keamanan & Privasi -->
            <a href="#" class="setting-item">
                <div class="icon-circle">
                    <!-- Icon Gembok -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 00-5.25 5.25v3a3 3 0 00-3 3v6.75a3 3 0 003 3h10.5a3 3 0 003-3v-6.75a3 3 0 00-3-3v-3c0-2.9-2.35-5.25-5.25-5.25zm3.75 8.25v-3a3.75 3.75 0 10-7.5 0v3h7.5z" clip-rule="evenodd" /></svg>
                </div>
                <span>Keamanan & Privasi</span>
            </a>

            <!-- 5. Bantuan (DIPERBARUI) -->
            <a href="{{ route('settings.help') }}" class="setting-item">
                <div class="icon-circle">
                    <!-- Icon Chat Bubble -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path fill-rule="evenodd" d="M4.804 21.644A6.707 6.707 0 006 21.75a6.721 6.721 0 003.583-1.029c.774.182 1.584.279 2.417.279 5.322 0 9.75-3.97 9.75-9 0-5.03-4.428-9-9.75-9s-9.75 3.97-9.75 9c0 2.409 1.025 4.587 2.674 6.192.232.226.277.428.254.543a3.73 3.73 0 01-.814 1.686.75.75 0 00.44 1.223zM8.25 10.875a1.125 1.125 0 100 2.25 1.125 1.125 0 000-2.25zM10.875 12a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0zm4.875-1.125a1.125 1.125 0 100 2.25 1.125 1.125 0 000-2.25z" clip-rule="evenodd" /></svg>
                </div>
                <span>Bantuan</span>
            </a>

            <!-- 6. Keluar -->
            <div class="setting-item" onclick="showLogoutModal()" style="cursor: pointer;">
                <div class="icon-circle">
                    <!-- Icon Logout Panah -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path fill-rule="evenodd" d="M12 2.25a.75.75 0 01.75.75v9a.75.75 0 01-1.5 0V3a.75.75 0 01.75-.75zM6.166 5.106a.75.75 0 010 1.06 8.25 8.25 0 1011.668 0 .75.75 0 111.06-1.06c3.808 3.807 3.808 9.98 0 13.788-3.809 3.808-9.98 3.808-13.788 0-3.808-3.809-3.808-9.98 0-13.788a.75.75 0 011.06 0z" clip-rule="evenodd" /></svg>
                </div>
                <span>Keluar</span>
            </div>

        </div>

    </main>
</div>

<!-- STYLING KHUSUS -->
<style>
    /* Item Menu: Flex row, rapi, teks hitam */
    .setting-item {
        display: flex;
        align-items: center;
        gap: 20px; /* Jarak antara lingkaran ikon dan teks */
        text-decoration: none;
        color: #000; /* Warna teks hitam */
        padding: 5px 0;
        transition: opacity 0.2s;
    }
    .setting-item:active {
        opacity: 0.6;
    }

    /* Lingkaran Putih untuk Icon */
    .icon-circle {
        width: 42px;
        height: 42px;
        background-color: white; /* Lingkaran putih */
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        /* Shadow halus agar terlihat timbul */
        box-shadow: 0 2px 5px rgba(0,0,0,0.06); 
        flex-shrink: 0;
        color: #1F2937; /* Warna ikon hitam/abu tua */
    }

    /* Teks Menu */
    .setting-item spana {
        font-size: 0.95rem;
        font-weight: 400; /* Regular font weight */
        color: #333;
    }
</style>
@endsection