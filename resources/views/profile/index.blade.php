@extends('layouts.app')

@section('content')
<!-- Container Utama: Menggunakan min-height: 100% dan padding-bottom dinamis -->
<div class="screen-container">
    
    <!-- Header Background (Cover) -->
    <div class="profile-header">
        @if($user->cover_photo)
            <img src="{{ asset('storage/covers/' . $user->cover_photo) }}?t={{ time() }}" class="cover-img">
        @else
            <div class="default-cover">
                <span>RUMAH IT</span>
            </div>
        @endif

        <!-- Tombol Aksi Header -->
        <div class="header-actions">
            <button onclick="document.getElementById('coverInput').click()" class="action-btn-circle" title="Ganti Sampul">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" /></svg>
            </button>
            <a href="{{ route('settings.index') }}" class="action-btn-circle" title="Pengaturan">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.212 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
            </a>
        </div>
    </div>

    <!-- Konten Profil -->
    <div class="profile-body">
        
        <!-- Info User (Avatar & Nama) -->
        <div class="user-info-section">
            <!-- Avatar -->
            <div class="avatar-wrapper">
                <div class="avatar-image-container">
                    @if($user->avatar)
                        <img src="{{ asset('storage/avatars/' . $user->avatar) }}?t={{ time() }}" class="avatar-img">
                    @else
                        <div class="default-avatar">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"></path></svg>
                        </div>
                    @endif
                </div>
                <!-- Tombol Edit Avatar -->
                <button onclick="document.getElementById('avatarInput').click()" class="edit-avatar-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                </button>
            </div>
            
            <!-- Nama & Join Date -->
            <div class="user-details">
                <h1 class="user-name">{{ $user->name }}</h1>
                <p class="user-join">Bergabung {{ $user->created_at->format('Y') }}</p>
            </div>

        </div>

        <!-- Stats Bar -->
        <div class="stats-container">
            <div class="stat-item">
                <div class="stat-icon-box">🎓</div> 
                <div class="stat-text">
                    <div class="stat-value">0</div>
                    <div class="stat-label">Pelatihan</div>
                </div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item center">
                <div class="stat-value">0</div>
                <div class="stat-label">Pengikut</div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item center">
                <div class="stat-value">0</div>
                <div class="stat-label">Mengikuti</div>
            </div>
        </div>

        <!-- Tombol Tambah Teman -->
        <button class="btn-add-friend">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4.5v15m7.5-7.5h-15" /></svg>
            TAMBAHKAN TEMAN
        </button>

        <!-- Ringkasan -->
        <h3 class="section-title">Ringkasan</h3>
        <div class="grid-summary">
            <div class="summary-item">
                <div class="s-icon">📅</div>
                <div class="s-info">
                    <div class="s-val">{{ $user->login_streak }}</div>
                    <div class="s-label">Total login</div>
                </div>
            </div>
            <div class="summary-item">
                <div class="s-icon">🟡</div>
                <div class="s-info">
                    <div class="s-val">{{ $user->points }}</div>
                    <div class="s-label">Poin Skill</div>
                </div>
            </div>
            <div class="summary-item">
                <div class="s-icon">🏆</div>
                <div class="s-info">
                    <div class="s-val">#--</div>
                    <div class="s-label">Peringkat</div>
                </div>
            </div>
            <div class="summary-item">
                <div class="s-icon">📚</div>
                <div class="s-info">
                    <div class="s-val">{{ $user->materials_completed }}</div>
                    <div class="s-label">Materi Selesai</div>
                </div>
            </div>
        </div>

        <!-- Pencapaian -->
        <div class="achievements-header">
            <h3 class="section-title" style="margin: 0;">Pencapaianmu</h3>
            <a href="#" class="view-all-link">LIHAT SEMUA</a>
        </div>
        
        <div class="achievement-box">
            <p>Belum ada pencapaian yang kamu dapatkan</p>
        </div>
        
        <!-- Ruang Kosong Ekstra untuk Mobile -->
        <div class="mobile-spacer"></div>

    </div>

    <!-- Form Upload Foto (Hidden) -->
    <form id="photoForm" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" id="coverInput" name="cover_photo" style="display: none;" accept="image/*" onchange="document.getElementById('photoForm').submit()">
        <input type="file" id="avatarInput" name="avatar" style="display: none;" accept="image/*" onchange="document.getElementById('photoForm').submit()">
    </form>

    @include('layouts.navigation')
</div>

<style>
    /* --- PERBAIKAN SCROLL & LAYOUT MOBILE --- */
    
    html, body {
        height: 100%;
        overflow-x: hidden;
        /* Pastikan body tidak membatasi scroll */
    }

    .screen-container {
        background-color: #eef4fc;
        width: 100%;
        /* Gunakan min-height, BUKAN height fix */
        min-height: 100vh; 
        position: relative;
        padding-bottom: 100px;
        /* Izinkan scroll vertikal secara eksplisit */
        overflow-y: auto; 
        -webkit-overflow-scrolling: touch;
    }

    /* --- HEADER COVER --- */
    .profile-header {
        position: relative;
        width: 100%;
        height: 160px; 
        background-color: #1f2937;
        /* Hapus overflow:hidden jika ada elemen anak yang perlu keluar, 
           tapi di sini kita simpan untuk memotong gambar cover */
        overflow: hidden; 
    }
    .cover-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }
    .default-cover {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #1e1e2e 0%, #2d2d44 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .default-cover span {
        color: rgba(255,255,255,0.1);
        font-size: 2.5rem;
        font-weight: 800;
    }
    
    /* Tombol Header */
    .header-actions {
        position: absolute;
        top: 15px;
        right: 15px;
        display: flex;
        gap: 10px;
        z-index: 20;
    }
    .action-btn-circle {
        width: 35px;
        height: 35px;
        background: rgba(0,0,0,0.4);
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 50%;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        backdrop-filter: blur(4px);
    }
    .action-btn-circle svg { width: 18px; height: 18px; }

    /* --- BODY & INFO --- */
    .profile-body {
        padding: 0 20px;
        position: relative;
        margin-top: -40px; /* Overlap cover */
        z-index: 5;
    }

    .user-info-section {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        margin-bottom: 20px;
    }

    /* Avatar */
    .avatar-wrapper {
        position: relative;
        margin-bottom: 10px;
    }
    .avatar-image-container {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: white;
        padding: 4px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .avatar-img, .default-avatar {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        background-color: #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9ca3af;
    }
    .default-avatar svg { width: 60%; }
    
    .edit-avatar-btn {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 28px;
        height: 28px;
        background: #3b82f6;
        border: 2px solid white;
        border-radius: 50%;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        z-index: 10;
    }
    .edit-avatar-btn svg { width: 14px; height: 14px; }

    /* Teks User */
    .user-text-details h1 {
        font-size: 1.4rem;
        font-weight: 800;
        color: #1f2937;
        margin: 0;
        line-height: 1.2;
    }
    .user-text-details p {
        font-size: 0.8rem;
        color: #6b7280;
        margin: 4px 0 0 0;
    }

    /* Statistik */
    .stats-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        background: white;
        padding: 15px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        width: 100%;
        /* Pastikan tidak overflow di layar kecil */
        flex-wrap: wrap;
    }
    .stat-item {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 80px; /* Mencegah item terlalu kecil */
    }
    .stat-item.center {
        justify-content: center;
        flex-direction: column;
        gap: 0;
    }
    .stat-icon-box {
        width: 40px;
        height: 40px;
        min-width: 40px;
        background: #eff6ff;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    .stat-text {
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .stat-value {
        font-weight: 800;
        font-size: 1rem;
        color: #1f2937;
        line-height: 1.1;
    }
    .stat-label {
        font-size: 0.7rem;
        color: #6b7280;
        font-weight: 600;
        white-space: nowrap;
    }
    .stat-divider {
        width: 1px;
        height: 30px;
        background-color: #e5e7eb;
        margin: 0 10px;
    }

    /* Tombol */
    .btn-add-friend {
        width: 100%;
        padding: 12px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 10px;
        color: #3b82f6;
        font-weight: 700;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        margin-bottom: 25px;
    }
    .btn-add-friend svg { width: 18px; }

    /* Grid Ringkasan */
    .section-title {
        font-size: 1.1rem;
        font-weight: 800;
        margin-bottom: 12px;
        color: #1f2937;
    }
    .grid-summary {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-bottom: 30px;
    }
    .summary-item {
        background: white;
        padding: 12px;
        border-radius: 12px;
        border: 1px solid #f3f4f6;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .s-icon { font-size: 1.4rem; }
    .s-val { font-weight: 800; color: #1f2937; font-size: 1rem; }
    .s-label { font-size: 0.7rem; color: #6b7280; }

    /* Pencapaian */
    .achievements-header {
        display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;
    }
    .view-all-link { font-size: 0.75rem; font-weight: 700; text-decoration: none; color: #3b82f6; }
    .empty-achievement {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        padding: 50px 20px;
        text-align: center;
        background-color: #f8fafc;
    }
    .empty-achievement p {
        margin: 0;
        color: #64748b;
        font-size: 0.9rem;
        font-weight: 500;
    }
    
    .mobile-spacer { height: 20px; }

    /* RESPONSIF KHUSUS MOBILE KECIL (< 400px) */
    @media (max-width: 400px) {
        .screen-container {
            padding-bottom: 120px; /* Tambah padding bawah di HP */
        }
        .profile-header { height: 150px; }
        .profile-body { margin-top: -40px; }
        .avatar-border { width: 80px; height: 80px; }
        
        .stats-container {
            padding: 10px;
            /* Di layar sangat sempit, kita bisa biarkan flex wrap atau kecilkan font */
        }
        .stat-item { 
            min-width: auto; 
        }
        .stat-divider {
            margin: 0 5px;
        }
        .stat-value { font-size: 0.9rem; }
        .stat-label { font-size: 0.6rem; }
        
        .grid-summary {
            /* Tetap 2 kolom tapi perkecil gap jika perlu */
            gap: 8px; 
        }
        .summary-item {
            padding: 10px;
            flex-direction: column; /* Stack icon di atas teks */
            text-align: center;
            justify-content: center;
        }
        
        .mobile-spacer { height: 80px; } /* Spacer lebih besar di HP agar bisa scroll sampai mentok */
    }

    /* TABLET & DESKTOP (Min-width: 768px) */
    @media (min-width: 768px) {
        .profile-body {
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            margin-top: -60px;
        }
        .profile-header { height: 240px; }
        .profile-info { 
            flex-direction: row; 
            align-items: flex-end; 
            gap: 20px; 
        }
        .avatar-container { margin-bottom: 0; }
        .avatar-border { width: 120px; height: 120px; border-width: 5px; }
        .edit-avatar-btn { width: 36px; height: 36px; right: 5px; bottom: 5px; }
        .user-details { padding-bottom: 10px; }
        
        .summary-grid { grid-template-columns: repeat(4, 1fr); }
        .summary-item { flex-direction: row; text-align: left; }
    }
</style>
@endsection