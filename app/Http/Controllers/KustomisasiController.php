<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kustomisasi;
use Illuminate\Support\Facades\Auth;

class KustomisasiController
{
    public function store(Request $request)
    {
        $request->validate([
            'tipe' => 'required|in:jenis,prioritas',
            'nama' => 'required|string|max:50',
            'warna' => 'required|string',
        ]);

        Kustomisasi::create([
            'user_id' => Auth::id(),
            'tipe' => $request->tipe,
            'nama' => $request->nama,
            'warna_bg' => "bg-{$request->warna}-100",
            'warna_text' => "text-{$request->warna}-700",
            'warna_border' => "border-{$request->warna}-300",
        ]);

        return redirect()->back()->with('success_kustom', 'Kustomisasi berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:50',
            'warna' => 'required|string',
        ]);

        $kustom = Kustomisasi::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        $kustom->update([
            'nama' => $request->nama,
            'warna_bg' => "bg-{$request->warna}-100",
            'warna_text' => "text-{$request->warna}-700",
            'warna_border' => "border-{$request->warna}-300",
        ]);

        return redirect()->back()->with('success_kustom', 'Kustomisasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kustom = Kustomisasi::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $kustom->delete();

        return redirect()->back()->with('success_kustom', 'Kustomisasi berhasil dihapus!');
    }
}