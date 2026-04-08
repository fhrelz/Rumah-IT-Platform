@extends('layouts.app')

@section('content')
<!-- Container Mobile untuk membatasi lebar di Desktop agar tidak terlalu jauh jaraknya -->
<div class="mobile-container">
    <!-- Menggunakan background yang lebih soft (kebiruan) sesuai tema aplikasi -->
    <div class="screen" style="background-color: #F3F6FA; min-height: 100vh;">
        
        <!-- Header: Panah Kiri, Teks Tengah (Menggunakan Grid agar presisi) -->
        <!-- Padding diperbesar (30px) agar tidak mepet tepi -->
        <div class="header-nav">
            <!-- Kolom 1: Tombol Kembali (Kiri) -->
            <a href="{{ route('settings.index') }}" class="back-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" width="28" height="28">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            
            <!-- Kolom 2: Judul (Tengah) -->
            <h2 class="page-title">Profil Saya</h2>
            
            <!-- Kolom 3: Kosong (Kanan) untuk penyeimbang layout grid -->
            <div style="width: 28px;"></div>
        </div>

        <main class="home-content">
            
            <!-- Avatar Besar -->
            <div class="avatar-section">
                <div class="avatar-box">
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('storage/avatars/' . Auth::user()->avatar) }}?t={{ time() }}" class="avatar-img">
                    @else
                        <div class="avatar-placeholder">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="60" height="60"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"></path></svg>
                        </div>
                    @endif
                </div>
                <a href="{{ route('profile.edit') }}" class="edit-link">Ubah Foto</a>
            </div>

            <!-- List Data -->
            <div class="data-list">
                
                <a href="{{ route('profile.edit') }}" class="data-item">
                    <span class="label">Nama</span>
                    <div class="value-row">
                        <span class="value">{{ $user->name }}</span>
                        <span class="arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                        </span>
                    </div>
                </a>

                <a href="{{ route('profile.edit') }}" class="data-item">
                    <span class="label">Email</span>
                    <div class="value-row">
                        <span class="value">{{ $user->email }}</span>
                        <span class="arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                        </span>
                    </div>
                </a>

                <a href="{{ route('profile.edit') }}" class="data-item">
                    <span class="label">Username</span>
                    <div class="value-row">
                        <span class="value">{{ $user->username ?? '-' }}</span>
                        <span class="arrow">
                             <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                        </span>
                    </div>
                </a>

                <a href="{{ route('profile.edit') }}" class="data-item">
                    <span class="label">Password</span>
                    <div class="value-row">
                        <span class="value">******</span>
                        <span class="arrow">
                             <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                        </span>
                    </div>
                </a>

                <a href="{{ route('profile.edit') }}" class="data-item">
                    <span class="label">Bio</span>
                    <div class="value-row">
                        <span class="value italic">{{ $user->bio ?? 'Tambahkan bio' }}</span>
                        <span class="arrow">
                             <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                        </span>
                    </div>
                </a>

                <a href="{{ route('profile.edit') }}" class="data-item">
                    <span class="label">No. Hp</span>
                    <div class="value-row">
                        <span class="value">{{ $user->phone ?? '-' }}</span>
                        <span class="arrow">
                             <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                        </span>
                    </div>
                </a>

            </div>

        </main>
    </div>
</div>

<style>
    /* Container Mobile: Sedikit dilebarkan agar di desktop tetap nyaman tapi fokus */
    .mobile-container {
        max-width: 480px; 
        margin: 0 auto;
        background-color: #F3F6FA;
        min-height: 100vh;
        box-shadow: 0 0 20px rgba(0,0,0,0.05);
    }

    /* Header Navigasi */
    .header-nav {
        padding: 30px 30px 10px 30px; /* Padding Kanan Kiri diperbesar jadi 30px */
        display: grid;
        grid-template-columns: 40px 1fr 40px; 
        align-items: center;
    }
    .back-btn {
        color: #333;
        text-decoration: none;
        display: flex;
        justify-content: flex-start;
        margin-left: -5px; 
    }
    .page-title {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 800;
        color: #000;
        text-align: center;
    }

    /* Content Area */
    .home-content {
        padding: 20px 30px; /* Padding Kanan Kiri diperbesar jadi 30px */
        text-align: center;
    }

    /* Avatar */
    .avatar-section {
        margin-bottom: 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .avatar-box {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        overflow: hidden;
        background-color: #8E7CC3;
        margin-bottom: 15px;
        /* Hapus border tebal putih jika ingin lebih flat seperti gambar */
        /* border: 4px solid white; */
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .avatar-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .avatar-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,0.8);
    }
    .edit-link {
        font-weight: 700;
        color: #000;
        text-decoration: none;
        font-size: 1rem;
    }

    /* List Data */
    .data-list {
        display: flex; 
        flex-direction: column; 
        gap: 0;
        margin-top: 10px;
    }
    .data-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 0; /* Vertical padding ditingkatkan */
        text-decoration: none;
        color: #333;
        border-bottom: 1px solid rgba(0,0,0,0.08); /* Border sedikit lebih jelas */
    }
    .data-item:last-child { border-bottom: none; }
    
    .label {
        font-size: 1rem; /* Font agak diperbesar */
        color: #1f2937;
        font-weight: 400; 
        text-align: left;
    }
    
    .value-row {
        display: flex;
        align-items: center;
        gap: 8px; 
        max-width: 65%; 
        justify-content: flex-end;
    }
    
    .value {
        font-size: 0.95rem;
        color: #555;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        text-align: right;
    }
    .value.italic { font-style: italic; color: #777; }
    
    .arrow {
        color: #000;
        display: flex;
        align-items: center;
    }
</style>
@endsection