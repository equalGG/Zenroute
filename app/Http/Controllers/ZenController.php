<?php

namespace App\Http\Controllers;

use App\Models\ZenSetting;
use App\Models\ZenBlockedSite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ZenController 
{
    public function index()
{
    $setting = ZenSetting::where('user_id', Auth::id())->first();
    $blockedSites = ZenBlockedSite::where('user_id', Auth::id())->get();



    return view('zen.index', compact('setting', 'blockedSites'));
}

    public function updateSetting(Request $request)
    {
        $request->validate([
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
        ]);

        ZenSetting::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'waktu_mulai' => $request->waktu_mulai,
                'waktu_selesai' => $request->waktu_selesai,
            ]
        );

        return back()->with('success_zen', 'Rentang waktu Mode Zen berhasil disimpan.');
    }

    public function toggleStatus(Request $request)
    {
        $setting = ZenSetting::where('user_id', Auth::id())->first();

        if (! $setting) {
            return back()->withErrors(['zen' => 'Atur rentang waktu terlebih dahulu sebelum mengaktifkan Mode Zen.']);
        }

        $setting->status = ! $setting->status;
        $setting->save();

        return back()->with('success_zen', $setting->status ? 'Mode Zen diaktifkan.' : 'Mode Zen dinonaktifkan.');
    }

    public function storeSite(Request $request)
    {
        $request->validate([
            'url' => 'required|string|max:255',
        ]);

        ZenBlockedSite::create([
            'user_id' => Auth::id(),
            'url' => $request->url,
        ]);

        return back()->with('success_zen', 'Situs berhasil ditambahkan ke daftar blokir.');
    }

    public function destroySite($id)
    {
        $site = ZenBlockedSite::where('user_id', Auth::id())->findOrFail($id);
        $site->delete();

        return back()->with('success_zen', 'Situs berhasil dihapus dari daftar blokir.');
    }
}