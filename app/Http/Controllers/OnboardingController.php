<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class OnboardingController extends Controller
{
    public function step1() { return view('onboarding.step1'); }
    public function step2() { return view('onboarding.step2'); }
    public function step3() { return view('onboarding.step3'); }
    public function step4() { return view('onboarding.step4'); }

    // Menyimpan pilihan sementara di session saat user memilih di Step 4
    public function selectCourse($course) {
        session(['temp_course' => $course]);
        return redirect()->route('onboarding.step5');
    }

    public function step5() { return view('onboarding.step5'); }

    // Finalisasi Onboarding
    public function finish() {
        $user = Auth::user();
        // Ambil dari session, default 'Python' jika tidak ada (untuk testing)
        $course = session('temp_course', 'Python'); 
        
        /** @var \App\Models\User $user */
        $user->learning_path = $course;
        $user->save();

        return redirect()->route('library.index');
    }
}