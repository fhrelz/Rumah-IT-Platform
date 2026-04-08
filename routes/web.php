<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\HelpController;   // Controller Fitur Bantuan
use App\Http\Controllers\AdminController;  // Controller Fitur Admin

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Ini adalah file rute utama untuk aplikasi web Anda.
| Pastikan tidak ada rute yang terhapus.
|
*/

// --- 1. RUTE UMUM (GUEST) ---
// Rute ini dapat diakses oleh pengguna yang belum login.

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    
    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // --- FITUR LUPA PASSWORD ---
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showEmailForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendOtp'])->name('password.email');
    
    Route::get('/verify-otp', [ForgotPasswordController::class, 'showOtpForm'])->name('password.otp');
    Route::post('/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])->name('password.verify');
    
    Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'updatePassword'])->name('password.update');

    Route::get('/password-reset-success', function () {
        return view('auth.reset-success');
    })->name('password.success');
});


// --- 2. RUTE TERPROTEKSI (AUTH) ---
// Rute ini HANYA dapat diakses setelah pengguna login.

Route::middleware('auth')->group(function () {
    
    // Dashboard / Home (User Biasa)
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- ONBOARDING ---
    Route::get('/onboarding/step-1', [OnboardingController::class, 'step1'])->name('onboarding.step1');
    Route::get('/onboarding/step-2', [OnboardingController::class, 'step2'])->name('onboarding.step2');
    Route::get('/onboarding/step-3', [OnboardingController::class, 'step3'])->name('onboarding.step3');
    Route::get('/onboarding/step-4', [OnboardingController::class, 'step4'])->name('onboarding.step4');
    Route::get('/onboarding/select-course/{course}', [OnboardingController::class, 'selectCourse'])->name('onboarding.selectCourse'); 
    Route::get('/onboarding/step-5', [OnboardingController::class, 'step5'])->name('onboarding.step5');
    Route::post('/onboarding/finish', [OnboardingController::class, 'finish'])->name('onboarding.finish');

    // --- PERPUSTAKAAN & GAME ENGINE ---
    Route::get('/library', [LibraryController::class, 'index'])->name('library.index');
    Route::get('/library/python/difficulty', [LibraryController::class, 'difficulty'])->name('library.python.difficulty');
    Route::post('/library/save-progress', [LibraryController::class, 'saveProgress'])->name('library.save_progress');

    // Level Pemula
    Route::get('/library/python/level-pemula', [LibraryController::class, 'levelPemula'])->name('library.python.pemula');
    Route::get('/library/python/pemula/pengenalan', [LibraryController::class, 'pemulaPengenalan'])->name('library.python.pemula.pengenalan');
    Route::get('/library/python/pemula/pengenalan/play', [LibraryController::class, 'playPemulaPengenalan'])->name('library.python.pemula.pengenalan.play');
    Route::get('/library/python/pemula/sintaks', [LibraryController::class, 'pemulaSintaks'])->name('library.python.pemula.sintaks');
    Route::get('/library/python/pemula/sintaks/play', [LibraryController::class, 'playPemulaSintaks'])->name('library.python.pemula.sintaks.play');
    Route::get('/library/python/pemula/tipe-data', [LibraryController::class, 'pemulaTipeData'])->name('library.python.pemula.tipe_data');
    Route::get('/library/python/pemula/tipe-data/play', [LibraryController::class, 'playPemulaTipeData'])->name('library.python.pemula.tipe_data.play');

    // Level Menengah
    Route::get('/library/python/level-menengah', [LibraryController::class, 'levelMenengah'])->name('library.python.menengah');
    Route::get('/library/python/menengah/if-else', [LibraryController::class, 'menengahIfElse'])->name('library.python.menengah.if_else');
    Route::get('/library/python/menengah/loops', [LibraryController::class, 'menengahLoops'])->name('library.python.menengah.loops');
    Route::get('/library/python/menengah/list-tuple', [LibraryController::class, 'menengahListTuple'])->name('library.python.menengah.list_tuple');
    Route::get('/library/python/menengah/function', [LibraryController::class, 'menengahFunction'])->name('library.python.menengah.function');
    Route::get('/library/python/menengah/modul', [LibraryController::class, 'menengahModul'])->name('library.python.menengah.modul');

    // Level Ahli
    Route::get('/library/python/level-ahli', [LibraryController::class, 'levelAhli'])->name('library.python.ahli');
    Route::get('/library/python/ahli/matrix', [LibraryController::class, 'ahliMatrix'])->name('library.python.ahli.matrix');
    Route::get('/library/python/ahli/analisis', [LibraryController::class, 'ahliAnalisis'])->name('library.python.ahli.analisis');

    // --- LEADERBOARD & PROFILE ---
    Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard.index');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/account', [ProfileController::class, 'account'])->name('profile.account');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    
    // --- SETTINGS & BANTUAN ---
    Route::get('/settings', function () { return view('settings.index'); })->name('settings.index');
    Route::get('/settings/help', [HelpController::class, 'create'])->name('settings.help');
    Route::post('/settings/help', [HelpController::class, 'store'])->name('settings.help.store');

    // --- RUTE KHUSUS ADMIN (FULL) ---
    // Middleware IsAdmin memastikan hanya user dengan role='admin' yang bisa masuk
    Route::middleware([\App\Http\Middleware\IsAdmin::class])->prefix('admin')->group(function () {
        
        // 1. Dashboard Admin
        Route::get('/home', [AdminController::class, 'index'])->name('admin.home');
        
        // 2. Monitoring Bantuan (Help Ticket)
        Route::get('/monitoring/help', [AdminController::class, 'monitoringHelp'])->name('admin.monitoring.help');
        Route::put('/monitoring/help/{id}', [AdminController::class, 'updateTicket'])->name('admin.ticket.update');

        // 3. Ajukan Materi Baru
        Route::get('/course/create', [AdminController::class, 'createCourse'])->name('admin.course.create');
        Route::post('/course/create', [AdminController::class, 'storeCourse'])->name('admin.course.store');

        // 4. Monitoring Pengguna
        Route::get('/monitoring/users', [AdminController::class, 'monitoringUsers'])->name('admin.monitoring.users');
        Route::delete('/monitoring/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.user.delete');
        
    });

});