<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman Home (Lobby)
     */
    public function index()
    {
        // Mengambil data pengguna yang sedang login
        $user = Auth::user();
        
        // Mengirim data pengguna ke view 'home'
        // Di dalam view, Anda bisa akses dengan $user->name, $user->email
        return view('home', ['user' => $user]);
    }
}