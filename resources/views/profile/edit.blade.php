@extends('layouts.app')

@section('content')
<div class="main-screen">
    
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- HEADER -->
        <!-- Sticky di bagian atas agar selalu terlihat -->
        <div class="edit-header">
            <!-- Tombol Kembali -->
            <a href="{{ route('profile.account') }}" class="btn-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" width="28" height="28">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            
            <h2 class="header-title">Edit Profil</h2>
            
            <!-- Tombol SIMPAN (Teks) -->
            <button type="submit" class="btn-save">
                SIMPAN
            </button>
        </div>

        <!-- KONTEN UTAMA -->
        <div class="content-container">
            
            <!-- 1. FOTO PROFIL (Selalu di Tengah) -->
            <div class="avatar-section">
                <div class="avatar-box">
                    <img id="avatarPreview" src="{{ Auth::user()->avatar ? asset('storage/avatars/' . Auth::user()->avatar) . '?t=' . time() : '' }}" 
                         style="display: {{ Auth::user()->avatar ? 'block' : 'none' }}; width: 100%; height: 100%; object-fit: cover;">
                    
                    <div id="avatarPlaceholder" style="display: {{ Auth::user()->avatar ? 'none' : 'flex' }}; width: 100%; height: 100%; align-items: center; justify-content: center; background-color: #7c71ac; color: white;">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="55" height="55"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"></path></svg>
                    </div>
                </div>
                <!-- Input File -->
                <input type="file" id="avatarInput" name="avatar" style="display: none;" accept="image/*" onchange="previewImage(this)">
                <label for="avatarInput" class="change-photo-text">Ubah Foto</label>
            </div>

            <!-- Pesan Sukses -->
            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- 2. FORM GRID (Responsif: 1 Kolom di HP, 2 Kolom di Desktop) -->
            <div class="form-grid">
                
                <!-- KOLOM KIRI (Data Utama) -->
                <div class="form-column">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-input">
                        @error('name') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-input">
                        @error('email') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-input" placeholder="Buat username">
                        @error('username') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- KOLOM KANAN (Data Tambahan) -->
                <div class="form-column">
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-input" placeholder="******">
                        <span class="info-text">(Isi jika ingin ubah)</span>
                        @error('password') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Bio</label>
                        <input type="text" name="bio" value="{{ old('bio', $user->bio) }}" class="form-input" placeholder="Tambahkan bio">
                    </div>

                    <div class="form-group">
                        <label>No. Hp</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input" placeholder="+62-xxxx-xxxx">
                    </div>
                </div>

            </div>
            <!-- Akhir Form Grid -->

        </div>
    </form>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatarPreview').src = e.target.result;
                document.getElementById('avatarPreview').style.display = 'block';
                document.getElementById('avatarPlaceholder').style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<style>
    /* --- CSS DASAR (Mobile First) --- */
    
    .main-screen {
        background-color: #F2F2F2; /* Abu-abu terang sesuai desain */
        min-height: 100vh;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center; /* Agar konten desktop di tengah */
    }

    /* Form membungkus semua, kita pastikan lebarnya penuh */
    form {
        width: 100%;
    }

    /* HEADER */
    .edit-header {
        width: 100%;
        padding: 20px 25px;
        background-color: #F2F2F2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 100;
        /* Batasi lebar header di desktop agar sejajar konten */
        max-width: 900px; 
        margin: 0 auto;
    }

    .btn-icon {
        color: #000;
        text-decoration: none;
        display: flex;
        align-items: center;
    }

    .header-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #000;
        margin: 0;
        position: absolute;
        left: 50%;
        transform: translateX(-50%); /* Teks benar-benar di tengah */
    }

    .btn-save {
        background: none;
        border: none;
        font-weight: 700;
        font-size: 0.95rem;
        color: #000;
        cursor: pointer;
        text-transform: uppercase;
        padding: 0;
    }

    /* KONTEN UTAMA */
    .content-container {
        padding: 20px 25px 80px 25px;
        width: 100%;
        max-width: 900px; /* Batas lebar di Desktop */
        margin: 0 auto;   /* Posisi tengah */
    }

    /* AVATAR */
    .avatar-section {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 40px;
    }
    .avatar-box {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        overflow: hidden;
        margin-bottom: 15px;
        /* Shadow halus seperti di gambar */
        box-shadow: 0 4px 10px rgba(0,0,0,0.1); 
    }
    .change-photo-text {
        font-size: 1rem;
        font-weight: 500;
        color: #000;
        cursor: pointer;
    }

    /* GRID FORM */
    .form-grid {
        display: grid;
        /* DEFAULT (Mobile): 1 Kolom */
        grid-template-columns: 1fr; 
        gap: 20px;
    }

    .form-column {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group label {
        font-size: 1rem;
        font-weight: 700; /* Bold Label */
        color: #000;
        margin-left: 2px;
    }

    .form-input {
        width: 100%;
        padding: 14px 16px;
        /* Warna Abu-abu Gelap untuk Input (Sesuai Desain Edit_Profil.png) */
        background-color: #D9D9D9; 
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        color: #333;
        font-family: 'Inter', sans-serif;
    }
    .form-input:focus {
        outline: 2px solid #999;
        background-color: #e0e0e0;
    }
    .form-input::placeholder {
        color: #777;
    }

    .info-text {
        font-size: 0.8rem;
        color: #666;
        margin-top: 4px;
    }
    .error-text {
        color: #dc2626;
        font-size: 0.85rem;
        margin-top: 4px;
    }
    .alert-success {
        background-color: #d1fae5;
        color: #065f46;
        padding: 12px;
        border-radius: 10px;
        margin-bottom: 25px;
        font-weight: 500;
    }

    /* --- RESPONSIVITAS (Breakpoints) --- */

    /* Tablet & Desktop (Layar > 768px) */
    @media (min-width: 768px) {
        .form-grid {
            /* MENGUBAH KE 2 KOLOM */
            grid-template-columns: 1fr 1fr; 
            gap: 40px; /* Jarak antar kolom lebih lebar */
        }

        .header-title {
            /* Di desktop font judul sedikit lebih besar */
            font-size: 1.4rem;
        }

        .content-container {
            /* Padding atas lebih besar di desktop */
            padding-top: 40px; 
        }
        
        .avatar-box {
            /* Avatar lebih besar di desktop */
            width: 120px;
            height: 120px;
        }
    }
</style>
@endsection