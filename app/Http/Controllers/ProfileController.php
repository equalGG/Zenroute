<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ProfileController
{
    public function index()
    {
        $userId = Auth::id();
        
        // JIKA user belum punya kustomisasi sama sekali, otomatis daftarkan pilihan bawaan ke database
        if (\App\Models\Kustomisasi::where('user_id', $userId)->count() === 0) {
            // Nilai Bawaan Jenis Kegiatan
            \App\Models\Kustomisasi::create(['user_id' => $userId, 'tipe' => 'jenis', 'nama' => 'kerja', 'warna_bg' => 'bg-indigo-100', 'warna_text' => 'text-indigo-700', 'warna_border' => 'border-indigo-300']);
            \App\Models\Kustomisasi::create(['user_id' => $userId, 'tipe' => 'jenis', 'nama' => 'istirahat', 'warna_bg' => 'bg-green-100', 'warna_text' => 'text-green-700', 'warna_border' => 'border-green-300']);
            \App\Models\Kustomisasi::create(['user_id' => $userId, 'tipe' => 'jenis', 'nama' => 'meeting', 'warna_bg' => 'bg-amber-100', 'warna_text' => 'text-amber-700', 'warna_border' => 'border-amber-300']);
            \App\Models\Kustomisasi::create(['user_id' => $userId, 'tipe' => 'jenis', 'nama' => 'belajar', 'warna_bg' => 'bg-blue-100', 'warna_text' => 'text-blue-700', 'warna_border' => 'border-blue-300']);
            
            // Nilai Bawaan Prioritas
            \App\Models\Kustomisasi::create(['user_id' => $userId, 'tipe' => 'prioritas', 'nama' => '1', 'warna_bg' => 'bg-red-100', 'warna_text' => 'text-red-700', 'warna_border' => 'border-red-200']);
            \App\Models\Kustomisasi::create(['user_id' => $userId, 'tipe' => 'prioritas', 'nama' => '2', 'warna_bg' => 'bg-orange-100', 'warna_text' => 'text-orange-700', 'warna_border' => 'border-orange-200']);
            \App\Models\Kustomisasi::create(['user_id' => $userId, 'tipe' => 'prioritas', 'nama' => '3', 'warna_bg' => 'bg-blue-100', 'warna_text' => 'text-blue-700', 'warna_border' => 'border-blue-200']);
            \App\Models\Kustomisasi::create(['user_id' => $userId, 'tipe' => 'prioritas', 'nama' => '4', 'warna_bg' => 'bg-gray-100', 'warna_text' => 'text-gray-700', 'warna_border' => 'border-gray-200']);
        }

        $kustomisasis = \App\Models\Kustomisasi::where('user_id', $userId)->get();
        return view('pengaturan', compact('kustomisasis'));
    }
    
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak cocok!']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success_password', 'Password berhasil diperbarui!');
    }
}