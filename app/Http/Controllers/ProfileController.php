<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Halaman Dashboard Profil (Grafik & Stats)
    public function index()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    // Halaman Detail "Profil Saya"
    public function account()
    {
        $user = Auth::user();
        return view('profile.account', compact('user'));
    }

    // Halaman Form Edit Profil
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    // Proses Update Data (Menangani Foto & Text)
    public function update(Request $request)
    {
        $user = Auth::user();

        // 1. Definisikan Rules Dasar (Untuk file & password)
        $rules = [
            'bio' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:15',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cover_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password' => 'nullable|min:6', 
        ];

        // 2. Tambahkan Rules Data Utama HANYA JIKA dikirim (dari halaman Edit Profil lengkap)
        // Ini memperbaiki bug upload foto di halaman depan yang gagal karena 'name' tidak dikirim
        if ($request->has('name')) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = ['required', 'email', Rule::unique('users')->ignore($user->id)];
            $rules['username'] = ['nullable', 'string', 'max:255', Rule::unique('users')->ignore($user->id)];
        }

        // Jalankan Validasi
        $request->validate($rules);

        // 3. Update Foto Profil (Avatar)
        if ($request->hasFile('avatar')) {
            // Hapus foto lama jika ada (dan bukan default)
            if ($user->avatar && Storage::disk('public')->exists('avatars/' . $user->avatar)) {
                Storage::disk('public')->delete('avatars/' . $user->avatar);
            }
            
            // Simpan foto baru
            $imageName = time().'_avatar.'.$request->avatar->extension();
            // Simpan ke disk 'public' folder 'avatars'
            $request->avatar->storeAs('avatars', $imageName, 'public'); 
            $user->avatar = $imageName;
        }

        // 4. Update Cover Photo
        if ($request->hasFile('cover_photo')) {
            if ($user->cover_photo && Storage::disk('public')->exists('covers/' . $user->cover_photo)) {
                Storage::disk('public')->delete('covers/' . $user->cover_photo);
            }
            
            $imageName = time().'_cover.'.$request->cover_photo->extension();
            $request->cover_photo->storeAs('covers', $imageName, 'public');
            $user->cover_photo = $imageName;
        }

        // 5. Update Data Text (Hanya jika input 'name' ada/sedang mode edit text)
        if ($request->has('name')) {
            $user->name = $request->name;
            $user->email = $request->email;
            $user->username = $request->username;
            $user->phone = $request->phone;
            $user->bio = $request->bio;

            // Update Password (Hanya jika diisi)
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
        }

        /** @var \App\Models\User $user */
        $user->save();

        // Redirect kembali dengan pesan sukses
        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}