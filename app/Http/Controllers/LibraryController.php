<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LibraryController extends Controller
{
    // --- HALAMAN UTAMA & NAVIGASI ---

    public function index() {
        $hasCourse = Auth::user()->learning_path != null;
        return view('library.index', compact('hasCourse'));
    }

    public function difficulty() { 
        return view('library.difficulty'); 
    }

    // --- SAVE PROGRESS (AJAX) ---
    public function saveProgress(Request $request)
    {
        $user = Auth::user();
        $key = $request->input('material_key'); 
        $index = $request->input('current_index');
        $xp = $request->input('xp_gained', 0);

        $progress = $user->course_progress ?? [];
        
        // Update hanya jika index baru lebih besar
        if (!isset($progress[$key]) || $index > $progress[$key]) {
            $progress[$key] = $index;
            $user->course_progress = $progress;
            
            if ($xp > 0) {
                $user->points += $xp;
            }
            
            $user->save();
        }

        return response()->json(['status' => 'success']);
    }

    // --- LEVEL PEMULA ---

    public function levelPemula() { 
        return view('library.python.pemula'); 
    }

    // 1. Pengenalan Python
    public function pemulaPengenalan() { 
        $user = Auth::user();
        $currentProgress = $user->course_progress['python_pemula_pengenalan'] ?? 0;
        return view('library.python.materials.pemula_pengenalan', compact('currentProgress')); 
    }

    public function playPemulaPengenalan() { 
        $user = Auth::user();
        $lastIndex = $user->course_progress['python_pemula_pengenalan'] ?? 0;
        return view('library.python.materials.play_pengenalan', compact('lastIndex')); 
    }

    // 2. Sintaks Dasar Python
    public function pemulaSintaks() { 
        $user = Auth::user();
        $currentProgress = $user->course_progress['python_pemula_sintaks'] ?? 0;
        return view('library.python.materials.pemula_sintaks', compact('currentProgress')); 
    }

    public function playPemulaSintaks() { 
        $user = Auth::user();
        $lastIndex = $user->course_progress['python_pemula_sintaks'] ?? 0;
        return view('library.python.materials.play_sintaks', compact('lastIndex')); 
    }

    // 3. Tipe Data & Operator
    public function pemulaTipeData() { 
        $user = Auth::user();
        $currentProgress = $user->course_progress['python_pemula_tipe_data'] ?? 0;
        return view('library.python.materials.pemula_tipe_data', compact('currentProgress')); 
    }

    public function playPemulaTipeData() {
        $user = Auth::user();
        $lastIndex = $user->course_progress['python_pemula_tipe_data'] ?? 0;
        return view('library.python.materials.play_tipe_data', compact('lastIndex'));
    }


    // --- LEVEL MENENGAH ---

    public function levelMenengah() { 
        return view('library.python.menengah'); 
    }

    public function menengahIfElse() { return view('library.python.materials.menengah_ifelse'); }
    public function menengahLoops() { return view('library.python.materials.menengah_loops'); }
    public function menengahListTuple() { return view('library.python.materials.menengah_list_tuple'); }
    public function menengahFunction() { return view('library.python.materials.menengah_function'); }
    public function menengahModul() { return view('library.python.materials.menengah_modul'); }


    // --- LEVEL AHLI ---

    public function levelAhli() { 
        return view('library.python.ahli'); 
    }

    public function ahliMatrix() { return view('library.python.materials.ahli_matrix'); }
    public function ahliAnalisis() { return view('library.python.materials.ahli_analisis'); }
}