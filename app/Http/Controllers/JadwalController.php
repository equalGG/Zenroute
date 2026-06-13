<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use Illuminate\Support\Str; 
use Illuminate\Support\Facades\Auth; // Tambahkan pemanggilan Auth

class JadwalController
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $tanggal_aktif = $request->input('tanggal', \Carbon\Carbon::today()->format('Y-m-d'));
        $kemarin = \Carbon\Carbon::parse($tanggal_aktif)->subDay()->format('Y-m-d');
        $filter_prio = $request->input('prioritas');
        $filter_jenis = $request->input('jenis');

        // Pastikan nilai bawaan kustomisasi ada di DB
        if (\App\Models\Kustomisasi::where('user_id', $userId)->count() === 0) {
            \App\Models\Kustomisasi::create(['user_id' => $userId, 'tipe' => 'jenis', 'nama' => 'kerja', 'warna_bg' => 'bg-indigo-100', 'warna_text' => 'text-indigo-700', 'warna_border' => 'border-indigo-300']);
            \App\Models\Kustomisasi::create(['user_id' => $userId, 'tipe' => 'jenis', 'nama' => 'istirahat', 'warna_bg' => 'bg-green-100', 'warna_text' => 'text-green-700', 'warna_border' => 'border-green-300']);
            \App\Models\Kustomisasi::create(['user_id' => $userId, 'tipe' => 'jenis', 'nama' => 'meeting', 'warna_bg' => 'bg-amber-100', 'warna_text' => 'text-amber-700', 'warna_border' => 'border-amber-300']);
            \App\Models\Kustomisasi::create(['user_id' => $userId, 'tipe' => 'jenis', 'nama' => 'belajar', 'warna_bg' => 'bg-blue-100', 'warna_text' => 'text-blue-700', 'warna_border' => 'border-blue-300']);
            \App\Models\Kustomisasi::create(['user_id' => $userId, 'tipe' => 'prioritas', 'nama' => '1', 'warna_bg' => 'bg-red-100', 'warna_text' => 'text-red-700', 'warna_border' => 'border-red-200']);
            \App\Models\Kustomisasi::create(['user_id' => $userId, 'tipe' => 'prioritas', 'nama' => '2', 'warna_bg' => 'bg-orange-100', 'warna_text' => 'text-orange-700', 'warna_border' => 'border-orange-200']);
            \App\Models\Kustomisasi::create(['user_id' => $userId, 'tipe' => 'prioritas', 'nama' => '3', 'warna_bg' => 'bg-blue-100', 'warna_text' => 'text-blue-700', 'warna_border' => 'border-blue-200']);
            \App\Models\Kustomisasi::create(['user_id' => $userId, 'tipe' => 'prioritas', 'nama' => '4', 'warna_bg' => 'bg-gray-100', 'warna_text' => 'text-gray-700', 'warna_border' => 'border-gray-200']);
        }

        $kustomisasis = \App\Models\Kustomisasi::where('user_id', $userId)->get();

        // Ambil jadwal hari ini DAN kemarin
        $all_jadwals = Jadwal::where('user_id', $userId)
            ->whereIn('tanggal', [$tanggal_aktif, $kemarin])
            ->get();

        // Filter jadwal lintas hari
        $jadwals = $all_jadwals->filter(function($jadwal) use ($tanggal_aktif, $kemarin) {
            if ($jadwal->tanggal === $tanggal_aktif) {
                return true;
            }
            
            if ($jadwal->tanggal === $kemarin) {
                $carbon_mulai = \Carbon\Carbon::parse($jadwal->jam_mulai);
                $menit_mulai = ($carbon_mulai->hour * 60) + $carbon_mulai->minute;
                return ($menit_mulai + $jadwal->durasi_kegiatan) > 1440; // Lebih dari 24 jam dalam menit
            }
            
            return false;
        });

        // Terapkan filter dropdown jika ada (case-insensitive)
        if ($filter_prio) {
            $jadwals = $jadwals->filter(fn($j) => strtolower((string)$j->prioritas) === strtolower($filter_prio));
        }
        if ($filter_jenis) {
            $jadwals = $jadwals->filter(fn($j) => strtolower($j->jenis_kegiatan) === strtolower($filter_jenis));
        }

        $jadwals = $jadwals->sortBy('jam_mulai');

        return view('index', compact('jadwals', 'tanggal_aktif', 'filter_prio', 'filter_jenis', 'kustomisasis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'jam_selesai' => 'required',
            'jenis_kegiatan' => 'required|string|max:50', // <-- Longgarkan validasi dari enum menjadi string
            'prioritas' => 'required|string|max:50',      // <-- Longgarkan validasi dari enum menjadi string
        ]);

        $mulai = \Carbon\Carbon::parse($request->jam);
        $selesai = \Carbon\Carbon::parse($request->jam_selesai);
        if ($selesai < $mulai) { $selesai->addDay(); } 
        $durasi_menit = $mulai->diffInMinutes($selesai);

        Jadwal::create([
            'id_kegiatan' => \Illuminate\Support\Str::uuid(),
            'user_id' => Auth::id(),
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam,
            'deskripsi' => $request->deskripsi,
            'durasi_kegiatan' => $durasi_menit,
            'jenis_kegiatan' => strtolower($request->jenis_kegiatan),
            'prioritas' => $request->prioritas,
        ]);

        return redirect()->route('jadwal.index');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'deskripsi' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'jam_selesai' => 'required',
            'jenis_kegiatan' => 'required|string|max:50', // <-- Ubah jadi string
            'prioritas' => 'required|string|max:50',      // <-- Ubah jadi string
        ]);

        $jadwal = Jadwal::where('id_kegiatan', $id)->where('user_id', Auth::id())->firstOrFail();
        
        $mulai = \Carbon\Carbon::parse($request->jam);
        $selesai = \Carbon\Carbon::parse($request->jam_selesai);
        if ($selesai < $mulai) { $selesai->addDay(); } 
        $durasi_menit = $mulai->diffInMinutes($selesai);

        $jadwal->update([
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam,
            'deskripsi' => $request->deskripsi,
            'durasi_kegiatan' => $durasi_menit,
            'jenis_kegiatan' => strtolower($request->jenis_kegiatan),
            'prioritas' => $request->prioritas,
        ]);

        return redirect()->back(); 
    }

    public function destroy($id)
    {
        // KUNCI: Pastikan jadwal yang mau dihapus adalah miliknya
        $jadwal = Jadwal::where('id_kegiatan', $id)->where('user_id', Auth::id())->firstOrFail();
        $jadwal->delete();

        return redirect()->back();
    }

    public function tracking(Request $request)
    {
        $userId = Auth::id();
        $tanggal_aktif = $request->input('tanggal', \Carbon\Carbon::today()->format('Y-m-d'));
        $rentang      = $request->input('rentang', 'harian');
        $filter_prio  = $request->input('prioritas');
        $filter_jenis = $request->input('jenis');

        $end_date = \Carbon\Carbon::parse($tanggal_aktif);
        $start_date = clone $end_date;

        switch ($rentang) {
            case '1_bulan': $start_date->subMonth(); break;
            case '3_bulan': $start_date->subMonths(3); break;
            case '1_tahun': $start_date->subYear(); break;
            case '3_tahun': $start_date->subYears(3); break;
            case '5_tahun': $start_date->subYears(5); break;
            default: break;
        }

        $query = Jadwal::where('user_id', $userId);

        if ($rentang === 'harian') {
            $query->whereDate('tanggal', $tanggal_aktif);
        } else {
            $query->whereBetween('tanggal', [$start_date->format('Y-m-d'), $end_date->format('Y-m-d')]);
        }

        $jadwals = $query->orderBy('tanggal', 'desc')->orderBy('jam_mulai', 'asc')->get();

        // Terapkan filter (case-insensitive)
        if ($filter_prio) {
            $jadwals = $jadwals->filter(fn($j) => strtolower((string)$j->prioritas) === strtolower($filter_prio));
        }
        if ($filter_jenis) {
            $jadwals = $jadwals->filter(fn($j) => strtolower($j->jenis_kegiatan) === strtolower($filter_jenis));
        }

        $total = $jadwals->count();
        $selesai = $jadwals->where('status', 'selesai')->count();
        $belum = $jadwals->where('status', 'belum')->count();
        $persentase = $total > 0 ? round(($selesai / $total) * 100) : 0;

        $stats_jenis = $jadwals->groupBy(function($item) {
            return strtolower($item->jenis_kegiatan);
        })->map->count();
        $stats_prioritas = $jadwals->countBy('prioritas');

        $kustomisasis = \App\Models\Kustomisasi::where('user_id', $userId)->get();

        return view('tracking', compact(
            'jadwals', 'tanggal_aktif', 'rentang',
            'total', 'selesai', 'belum', 'persentase',
            'stats_jenis', 'stats_prioritas', 'kustomisasis',
            'filter_prio', 'filter_jenis'
        ));
    }

    public function toggleStatus($id)
    {
        $jadwal = Jadwal::where('id_kegiatan', $id)->where('user_id', Auth::id())->firstOrFail();
        
        $jadwal->update([
            'status' => $jadwal->status === 'selesai' ? 'belum' : 'selesai'
        ]);

        return redirect()->back();
    }

    public function updateWaktu(Request $request, $id)
    {
        $request->validate([
            'jam_mulai' => 'required',
            'durasi_kegiatan' => 'required|integer|min:1',
        ]);

        $jadwal = Jadwal::where('id_kegiatan', $id)->where('user_id', Auth::id())->firstOrFail();
        
        $jadwal->update([
            'jam_mulai' => $request->jam_mulai,
            'durasi_kegiatan' => $request->durasi_kegiatan,
        ]);

        return response()->json(['success' => true]);
    }
}