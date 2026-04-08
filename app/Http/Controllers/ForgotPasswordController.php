<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\User;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    // 1. Tampilkan Form Email
    public function showEmailForm()
    {
        return view('auth.forgot-password');
    }

    // 2. Proses Kirim OTP
    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        // Generate OTP 5 Digit
        $otp = rand(10000, 99999);

        // Simpan ke Database
        DB::table('password_reset_otps')->updateOrInsert(
            ['email' => $request->email],
            [
                'email' => $request->email,
                'otp' => $otp,
                'created_at' => Carbon::now()
            ]
        );

        // --- SIMULASI PENGIRIMAN EMAIL ---
        // Karena di localhost seringkali tidak ada mail server,
        // Kita akan "mengirim" OTP ke Log File Laravel.
        // Buka file: storage/logs/laravel.log untuk melihat OTP-nya.
        Log::info("OTP untuk {$request->email} adalah: {$otp}");
        
        // Simpan email di session untuk langkah selanjutnya
        session(['reset_email' => $request->email]);

        return redirect()->route('password.otp')->with('success', 'Kode OTP telah dikirim ke email Anda (Cek Log/Console).');
    }

    // 3. Tampilkan Form OTP
    public function showOtpForm()
    {
        if (!session('reset_email')) {
            return redirect()->route('password.request');
        }
        return view('auth.verify-otp');
    }

    // 4. Verifikasi OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp_1' => 'required',
            'otp_2' => 'required',
            'otp_3' => 'required',
            'otp_4' => 'required',
            'otp_5' => 'required',
        ]);

        $otpInput = $request->otp_1 . $request->otp_2 . $request->otp_3 . $request->otp_4 . $request->otp_5;
        $email = session('reset_email');

        // Cek Database
        $record = DB::table('password_reset_otps')
                    ->where('email', $email)
                    ->where('otp', $otpInput)
                    ->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'Kode OTP salah!']);
        }

        // Jika benar, beri tanda "verified" di session
        session(['otp_verified' => true]);

        return redirect()->route('password.reset');
    }

    // 5. Tampilkan Form Reset Password
    public function showResetForm()
    {
        if (!session('otp_verified') || !session('reset_email')) {
            return redirect()->route('password.request');
        }
        return view('auth.reset-password');
    }

    // 6. Proses Update Password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $email = session('reset_email');
        $user = User::where('email', $email)->first();

        // Update Password
        $user->password = Hash::make($request->password);
        $user->save();

        // Hapus OTP bekas
        DB::table('password_reset_otps')->where('email', $email)->delete();

        // Hapus session
        session()->forget(['reset_email', 'otp_verified']);

        return redirect()->route('password.success');
    }
}