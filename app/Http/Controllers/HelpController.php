<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HelpTicket;
use Illuminate\Support\Facades\Auth;

class HelpController extends Controller
{
    // Menampilkan Halaman Form Bantuan
    public function create()
    {
        return view('settings.help');
    }

    // Menyimpan Keluhan ke Database
    public function store(Request $request)
    {
        // Validasi input agar tidak kosong
        $request->validate([
            'category' => 'required|string',
            'description' => 'required|string|min:10', // Minimal 10 karakter agar jelas
        ]);

        // Simpan ke database
        HelpTicket::create([
            'user_id' => Auth::id(),
            'category' => $request->category,
            'description' => $request->description,
            'status' => 'pending', // Status awal selalu 'pending' (menunggu)
        ]);

        // Redirect kembali dengan pesan sukses
        return redirect()->route('settings.help')->with('success', 'Laporan Anda telah terkirim. Admin akan segera meninjaunya.');
    }
}