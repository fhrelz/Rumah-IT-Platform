@extends('layouts.app')

@section('content')
<div class="screen admin-screen">
    
    <!-- ADMIN HEADER -->
    <header class="admin-header">
        <div class="admin-profile">
            <div class="admin-avatar">
                <!-- Logo Putih -->
                <img src="{{ asset('assets/img/logo_putih.png') }}" alt="Admin Logo">
            </div>
            <div class="admin-info">
                <span class="role-badge">ADMINISTRATOR</span>
                <h2 class="admin-name">{{ Auth::user()->name }}</h2>
            </div>
        </div>
        
        <!-- Tombol Logout Khusus Admin -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-admin-logout" title="Keluar">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="24" height="24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                </svg>
            </button>
        </form>
    </header>

    <main class="admin-content">
        
        <div class="welcome-banner">
            <h3>Selamat Datang di Panel Admin</h3>
            <p>Pilih menu di bawah untuk mengelola sistem Rumah IT.</p>
        </div>

        <!-- MENU GRID ADMIN -->
        <div class="admin-menu-grid">
            
            <!-- 1. Monitoring Bantuan Pengguna -->
            <a href="{{ route('admin.monitoring.help') }}" class="admin-card">
                <div class="card-icon-box blue">
                    <!-- Icon Chat/Support -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="32" height="32">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 01-.923 1.785A5.969 5.969 0 006 21c1.282 0 2.47-.402 3.445-1.087.81.22 1.668.337 2.555.337z" />
                    </svg>
                </div>
                <div class="card-details">
                    <h4>Monitoring Bantuan</h4>
                    <p>Cek tiket keluhan & masukan user</p>
                </div>
                <div class="card-arrow">→</div>
            </a>

            <!-- 2. Ajukan Materi Baru -->
            <a href="{{ route('admin.course.create') }}" class="admin-card">
                <div class="card-icon-box green">
                    <!-- Icon Plus Document -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="32" height="32">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="card-details">
                    <h4>Ajukan Materi Baru</h4>
                    <p>Tambah modul atau kuis baru</p>
                </div>
                <div class="card-arrow">→</div>
            </a>

            <!-- 3. Monitoring Pengguna Bermasalah -->
            <a href="{{ route('admin.monitoring.users') }}" class="admin-card">
                <div class="card-icon-box red">
                    <!-- Icon Warning User -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="32" height="32">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
                <div class="card-details">
                    <h4>Pengguna Bermasalah</h4>
                    <p>Pantau aktivitas mencurigakan</p>
                </div>
                <div class="card-arrow">→</div>
            </a>

        </div>

    </main>
</div>

<style>
    /* Admin Specific Styles */
    .admin-screen {
        background-color: #F1F5F9; /* Slate Grey Light */
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .admin-header {
        background-color: #1E293B; /* Slate Dark - Warna Khas Admin */
        padding: 20px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .admin-profile {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .admin-avatar {
        width: 50px;
        height: 50px;
        background-color: rgba(255,255,255,0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 5px;
    }
    .admin-avatar img { width: 100%; height: auto; }

    .role-badge {
        font-size: 0.7rem;
        background-color: #F59E0B; /* Orange */
        color: #111;
        padding: 2px 8px;
        border-radius: 4px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .admin-name {
        margin: 5px 0 0 0;
        font-size: 1rem;
        font-weight: 600;
    }

    .btn-admin-logout {
        background: transparent;
        border: 1px solid rgba(255,255,255,0.2);
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-admin-logout:hover { background: rgba(255,255,255,0.1); }

    .admin-content {
        padding: 30px 25px;
        flex-grow: 1;
    }

    .welcome-banner {
        margin-bottom: 30px;
    }
    .welcome-banner h3 { margin: 0; color: #1E293B; font-size: 1.5rem; font-weight: 800; }
    .welcome-banner p { margin: 5px 0 0 0; color: #64748B; font-size: 0.95rem; }

    .admin-menu-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .admin-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 20px;
        text-decoration: none;
        color: #333;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        border: 1px solid #E2E8F0;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .admin-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 15px rgba(0,0,0,0.05);
        border-color: #CBD5E1;
    }

    .card-icon-box {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        flex-shrink: 0;
    }
    /* Warna-warni Icon */
    .card-icon-box.blue { background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%); }
    .card-icon-box.green { background: linear-gradient(135deg, #10B981 0%, #059669 100%); }
    .card-icon-box.red { background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%); }

    .card-details h4 { margin: 0; font-size: 1.1rem; font-weight: 700; color: #1E293B; }
    .card-details p { margin: 4px 0 0 0; font-size: 0.85rem; color: #64748B; }

    .card-arrow {
        margin-left: auto;
        font-size: 1.5rem;
        color: #CBD5E1;
        font-weight: 300;
    }

    /* Responsif Desktop */
    @media (min-width: 768px) {
        .admin-menu-grid {
            grid-template-columns: repeat(3, 1fr);
        }
        .admin-card {
            flex-direction: column;
            text-align: center;
            padding: 40px 20px;
        }
        .card-arrow { display: none; }
        .card-details { margin-top: 10px; }
    }
</style>
@endsection