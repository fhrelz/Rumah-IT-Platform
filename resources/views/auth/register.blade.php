@extends('layouts.guest')

@section('content')
<!-- Layar 4: Register Screen (Sekarang jadi konten utama) -->
<div id="register-screen" class="screen">
    <header class="login-header">
        <!-- Header dikosongkan sesuai desain -->
    </header>

    <main class="login-card" id="register-card">
        <h1>Daftar</h1>
        
        <!-- Form Register Laravel -->
        <form id="register-form" method="POST" action="{{ route('register') }}">
            @csrf <!-- Token Keamanan Laravel -->

            <div class="input-group">
                <input type="text" id="register-username" name="username" placeholder="Masukkan Username..." required value="{{ old('username') }}">
                @error('username')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>
            <div class="input-group">
                <input type="email" id="register-email" name="email" placeholder="Masukkan email..." required value="{{ old('email') }}">
                @error('email')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>
            <div class="input-group">
                <input type="password" id="register-password" name="password" placeholder="Masukkan password..." required>
                @error('password')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>
            <div class="input-group">
                <input type="password" id="register-confirm-password" name="password_confirmation" placeholder="Konfirmasi Password..." required>
            </div>
            
            <div class="terms-group">
                <input type="checkbox" id="terms" name="terms" required>
                <label for="terms">Syarat & Ketentuan Penggunaan</label>
                @error('terms')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <button type="submit" class="login-button">Daftar</button>
        </form>
        
        <div class="social-login">
            <span class="social-login-label">Daftar dengan akun lain?</span>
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
            Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
        </p>
    </main>
</div>
@endsection