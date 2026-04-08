@extends('layouts.app')

@section('content')
<div class="screen" style="background-color: #F6F8FD; min-height: 100vh;">
    
    <!-- HEADER -->
    <div style="padding: 30px 25px 20px 25px; display: flex; align-items: center; gap: 15px;">
        <a href="{{ route('settings.index') }}" style="color: #1F2937; text-decoration: none; display: flex; align-items: center;">
            <!-- Icon Panah Kiri -->
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="26" height="26">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
        </a>
        <h2 style="margin: 0; font-size: 1rem; font-weight: 800; color: #1F2937; text-transform: uppercase; letter-spacing: 0.5px;">PUSAT BANTUAN</h2>
    </div>

    <main class="home-content" style="padding: 10px 25px;">
        
        <!-- Intro Text -->
        <div style="margin-bottom: 25px;">
            <h3 style="margin: 0 0 5px 0; font-size: 1.1rem; font-weight: 700; color: #111;">Butuh Bantuan?</h3>
            <p style="margin: 0; font-size: 0.9rem; color: #6B7280; line-height: 1.5;">
                Sampaikan masalah atau keluhanmu terkait aplikasi Rumah IT. Laporanmu akan diteruskan ke tim Admin.
            </p>
        </div>

        <!-- Feedback Messages (Muncul setelah kirim) -->
        @if(session('success'))
            <div style="background-color: #d1fae5; color: #065f46; padding: 15px; border-radius: 12px; margin-bottom: 25px; font-size: 0.9rem; border: 1px solid #a7f3d0; display: flex; gap: 10px; align-items: start;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20" style="flex-shrink: 0; margin-top: 1px;"><path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm13.36-1.814a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z" clip-rule="evenodd" /></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Form Input -->
        <form action="{{ route('settings.help.store') }}" method="POST">
            @csrf <!-- Token Keamanan Wajib Laravel -->
            
            <!-- 1. Kategori Masalah -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 700; color: #374151; margin-bottom: 8px; font-size: 0.95rem;">Jenis Masalah</label>
                <div class="custom-select-wrapper">
                    <select name="category" required class="form-input">
                        <option value="" disabled selected>Pilih kategori...</option>
                        <option value="Akun">Masalah Akun & Login</option>
                        <option value="Materi">Materi / Konten Belajar</option>
                        <option value="Bug">Bug / Error Aplikasi</option>
                        <option value="Fitur">Saran Fitur Baru</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                    <!-- Icon Panah Bawah Custom -->
                    <div class="select-arrow">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                    </div>
                </div>
            </div>

            <!-- 2. Detail Keluhan -->
            <div style="margin-bottom: 30px;">
                <label style="display: block; font-weight: 700; color: #374151; margin-bottom: 8px; font-size: 0.95rem;">Detail Keluhan</label>
                <textarea name="description" rows="6" required class="form-input" placeholder="Jelaskan masalah yang kamu alami secara detail..." style="resize: none;"></textarea>
                <p style="font-size: 0.75rem; color: #9CA3AF; margin-top: 6px; text-align: right;">Min. 10 karakter</p>
            </div>

            <!-- Tombol Kirim -->
            <button type="submit" class="btn-submit">
                KIRIM LAPORAN
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="20" height="20">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                </svg>
            </button>

        </form>

        <!-- Kontak Langsung (Opsional) -->
        <div style="margin-top: 40px; text-align: center; border-top: 1px solid #E5E7EB; padding-top: 25px;">
            <p style="color: #6B7280; font-size: 0.85rem; margin-bottom: 10px;">Atau hubungi kami via email:</p>
            <a href="mailto:support@rumahit.com" style="color: #d99028; font-weight: 700; text-decoration: none;">support@rumahit.com</a>
        </div>

    </main>
</div>

<style>
    /* Styling Form Input (Konsisten dengan style.css) */
    .form-input {
        width: 100%;
        padding: 14px 16px;
        background-color: white; 
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        font-size: 0.95rem;
        color: #333;
        font-family: 'Inter', sans-serif;
        transition: border-color 0.2s, box-shadow 0.2s;
        appearance: none; /* Hilangkan default style browser */
    }

    .form-input:focus {
        outline: none;
        border-color: #d99028; /* Warna Oranye Rumah IT */
        box-shadow: 0 0 0 3px rgba(217, 144, 40, 0.1);
    }

    .form-input::placeholder {
        color: #9CA3AF;
    }

    /* Custom Select Wrapper */
    .custom-select-wrapper {
        position: relative;
    }
    
    .select-arrow {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        color: #6B7280;
    }

    /* Tombol Submit */
    .btn-submit {
        width: 100%;
        padding: 14px;
        background: linear-gradient(90deg, #dfb95f 0%, #c0903c 100%); /* Gradien Emas/Oranye */
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 10px rgba(192, 144, 60, 0.3);
        transition: transform 0.1s, box-shadow 0.1s;
    }

    .btn-submit:active {
        transform: scale(0.98);
        box-shadow: 0 2px 5px rgba(192, 144, 60, 0.3);
    }
</style>
@endsection