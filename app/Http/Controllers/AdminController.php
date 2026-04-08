<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\HelpTicket;
use App\Models\CourseSubmission; // <--- PERBAIKAN: Baris ini WAJIB ada agar error hilang
use App\Models\User; // WAJIB: Import Model User
use App\Models\DeletedUser; // WAJIB: Import Model Arsip
use App\Mail\NewCourseSubmissionMail;

class AdminController extends Controller
{
    // Halaman Utama Dashboard Admin
    public function index()
    {
        return view('admin.home');
    }

    // --- MONITORING BANTUAN ---
    public function monitoringHelp() {
        // Ambil tiket dengan data user pengirimnya
        // Urutkan status: pending, processed, resolved (agar yang selesai di bawah)
        // Kemudian urutkan berdasarkan tanggal terbaru
        $tickets = HelpTicket::with('user')
                    ->orderByRaw("FIELD(status, 'pending', 'processed', 'resolved') ASC")
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('admin.monitoring_help', compact('tickets'));
    }

    // Proses Update Tiket oleh Admin
    public function updateTicket(Request $request, $id) {
        $request->validate([
            'status' => 'required',
            'admin_response' => 'nullable|string'
        ]);

        $ticket = HelpTicket::findOrFail($id);
        
        $ticket->update([
            'status' => $request->status,
            'admin_response' => $request->admin_response
        ]);

        return back()->with('success', 'Status tiket berhasil diperbarui.');
    }

    // --- PENGAJUAN MATERI BARU ---
    
    // 1. Tampilkan Halaman Form & Riwayat
    public function createCourse() {
        // Ambil riwayat pengajuan milik admin yang sedang login
        $submissions = CourseSubmission::where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('admin.create_course', compact('submissions'));
    }

    // 2. Proses Simpan ke DB & Kirim Email
    public function storeCourse(Request $request) {
        // Validasi Input
        $request->validate([
            'title' => 'required|string|max:255',
            'character_choice' => 'required|string',
            'description' => 'required|string',
        ]);

        // Simpan ke Database
        $submission = CourseSubmission::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'character_choice' => $request->character_choice,
            'description' => $request->description,
            'status' => 'MENUNGGU RESPON' 
        ]);

        // Kirim Email ke Developer
        try {
            Mail::to('muhmmadfahrel@gmail.com')->send(new NewCourseSubmissionMail($submission));
            $message = 'Pengajuan berhasil disimpan dan email terkirim ke Developer.';
        } catch (\Exception $e) {
            $message = 'Pengajuan berhasil disimpan, namun GAGAL mengirim email (Cek koneksi internet/SMTP).';
        }

        return back()->with('success', $message);
    }

    // --- MONITORING PENGGUNA ---
    
    // 1. Tampilkan Halaman Monitoring
    public function monitoringUsers() {
        // Ambil User Aktif (Kecuali Admin sendiri)
        $activeUsers = User::where('role', '!=', 'admin')
                        ->orderBy('created_at', 'desc')
                        ->get();

        // Ambil Riwayat User yang Dihapus
        $deletedUsers = DeletedUser::orderBy('deleted_at_timestamp', 'desc')->get();

        return view('admin.monitoring_users', compact('activeUsers', 'deletedUsers'));
    }

    // 2. Proses Hapus User (Pindahkan ke Arsip dulu)
    public function deleteUser($id) {
        $user = User::findOrFail($id);

        // A. Simpan ke tabel DeletedUser (Arsip)
        DeletedUser::create([
            'name' => $user->name,
            'email' => $user->email,
            'username' => $user->username,
            'points' => $user->points,
            'materials_completed' => $user->materials_completed,
            'account_created_at' => $user->created_at,
            'deleted_at_timestamp' => now(),
        ]);

        // B. Hapus User dari Tabel Utama (Hard Delete)
        $userName = $user->name; // Simpan nama untuk pesan sukses
        $user->delete();

        return back()->with('success', "Pengguna '$userName' berhasil dihapus dan diarsipkan.");
    }
}