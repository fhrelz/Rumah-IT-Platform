@extends('layouts.app')

@section('content')
<div class="screen" style="background-color: #eef4fc;">
    <!-- Header Fixed -->
    <div style="background-color: #d99028; padding: 20px; text-align: center; color: white; font-weight: 700; font-size: 1.2rem; position: fixed; top: 0; left: 0; width: 100%; z-index: 10; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        PERPUSTAKAAN
    </div>

    <main class="home-content" style="padding: 20px; padding-top: 80px; padding-bottom: 100px;">
        
        <!-- Kondisi: Jika User BELUM Memilih Materi (Pengguna Baru) -->
        @if(!$hasCourse)
            <div style="text-align: center; margin-top: 50px;">
                <div class="empty-state-container" style="background: white; border-radius: 16px; padding: 40px 20px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                    <div style="width: 80px; height: 80px; background-color: #f3f4f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#9ca3af" style="width: 40px; height: 40px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <h3 style="color: #333; font-size: 1.1rem; margin-bottom: 10px;">Belum ada materi</h3>
                    <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 20px;">Mulai perjalanan belajarmu sekarang!</p>
                    
                    <!-- Tombol Cari Materi (Trigger Onboarding) -->
                    <a href="{{ route('onboarding.step1') }}" style="display: inline-block; background-color: #d99028; color: white; padding: 12px 30px; border-radius: 25px; text-decoration: none; font-weight: 600; box-shadow: 0 4px 6px rgba(217, 144, 40, 0.3);">
                        Cari Materi +
                    </a>
                </div>
            </div>

        <!-- Kondisi: Jika User SUDAH Memilih Materi (Python) -->
        @else
            <!-- Header Section -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h3 style="font-size: 1rem; font-weight: 600; color: #333; margin: 0;">Materi Yang Dipelajari</h3>
                <a href="#" style="font-size: 0.8rem; color: #d99028; text-decoration: none; font-weight: 600;">Lihat Semua</a>
            </div>

            <!-- Card Python (Sesuai Gambar Library_Umum_(Setelah-User-Question).png) -->
            <div class="course-card" style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eee;">
                <!-- Banner Atas -->
                <div style="height: 120px; background: linear-gradient(135deg, #4caf50 0%, #ffeb3b 100%); position: relative; display: flex; justify-content: center; align-items: center;">
                    <!-- Icon Python -->
                    <img src="{{ asset('assets/img/python_logo.png') }}" onerror="this.src='https://placehold.co/80x80/transparent/white?text=Python'" style="width: 80px; height: 80px; object-fit: contain;">
                </div>
                
                <!-- Info Bawah -->
                <div style="padding: 20px;">
                    <h2 style="margin: 0 0 5px 0; font-size: 1.2rem; font-weight: 800; color: #333;">Python</h2>
                    <p style="margin: 0 0 15px 0; font-size: 0.85rem; color: #666;">Python</p>
                    
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; font-size: 0.75rem; color: #888;">
                        <span>📄 Web Pemrograman</span>
                        <span>|</span>
                        <span>Sistem Informasi</span>
                    </div>

                    <div style="display: flex; justify-content: space-between; font-size: 0.75rem; color: #666; margin-bottom: 5px;">
                        <span>Progress</span>
                        <span>0 dari 10 Materi</span>
                    </div>
                    <!-- Progress Bar -->
                    <div style="width: 100%; height: 6px; background-color: #eee; border-radius: 3px; overflow: hidden; margin-bottom: 20px;">
                        <div style="width: 0%; height: 100%; background-color: #d99028;"></div>
                    </div>

                    <!-- Tombol Mulai -->
                    <a href="{{ route('library.python.difficulty') }}" style="display: block; width: 100%; text-align: center; background-color: #a05e55; color: white; padding: 12px; border-radius: 8px; text-decoration: none; font-weight: 700; transition: background 0.2s;">
                        Mulai
                    </a>
                </div>
            </div>
        @endif

    </main>

    @include('layouts.navigation')
</div>
@endsection