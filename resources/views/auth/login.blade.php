@extends('layouts.guest')

@section('content')
<!-- Layar 3: Login Screen (Sekarang jadi konten utama) -->
<div id="login-screen" class="screen">
    <header class="login-header">
        <div class="logo-container">
            <!-- Ganti path gambar sesuai aset Anda -->
            <img src="{{ asset('assets/img/logo_putih.png') }}" alt="Logo Rumah IT Putih" style="width: 150px;">
        </div>
    </header>

    <main class="login-card">
        <h1>Masuk</h1>

        <!-- Tampilkan error validasi general -->
        @if ($errors->any())
            <div style="color: red; font-size: 0.875rem; margin-bottom: 1rem; text-align: center;">
                {{ $errors->first('email') }}
            </div>
        @endif
        
        <!-- Form Login Laravel -->
        <form id="login-form" method="POST" action="{{ route('login') }}">
            @csrf <!-- Token Keamanan Laravel -->

            <div class="input-group">
                <input type="email" id="login-email" name="email" placeholder="Masukkan email..." required value="{{ old('email') }}">
            </div>
            
            <div class="input-group" style="margin-bottom: 5px;">
                <input type="password" id="login-password" name="password" placeholder="Masukkan password..." required>
            </div>

            <!-- LINK LUPA PASSWORD (DIPERBAIKI) -->
            <!-- Diletakkan DI LUAR input-group agar tidak tumpang tindih -->
            <div style="text-align: right; margin-bottom: 15px;">
                <a href="{{ route('password.request') }}" class="forgot-password" style="color: #6b7280; text-decoration: none; font-size: 0.875rem; cursor: pointer;">Lupa Password?</a>
            </div>
            
            <button type="submit" class="login-button">Masuk</button>
        </form>
        
        <div class="social-login">
            <span class="social-login-label">Masuk dengan akun lain?</span>
            <div class="social-icons">
                <div class="social-icon">
                    <img src="{{ asset('assets/img/google.png') }}" alt="Logo Google" class="social-img">
                </div>
                <div class="social-icon">
                    <img src="{{ asset('assets/img/facebook.png') }}" alt="Logo Facebook" class="social-img">
                </div>
                <div class="social-icon">
                    <img src="{{ asset('assets/img/x.png') }}" alt="Logo X" class="social-img">
                </div>
            </div>
        </div>
        
        <p class="register-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
        </p>
    </main>
</div>
@endsection