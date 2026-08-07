<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Route Tracking - Zenroute LiteV1</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900" x-data="{ sidebarOpen: false }">

    <div class="flex h-screen overflow-hidden bg-gray-50">
        
        <div x-show="sidebarOpen" class="relative z-50" role="dialog" aria-modal="true" x-cloak>
            <div x-show="sidebarOpen" x-transition:opacity class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm" @click="sidebarOpen = false"></div>
            <div class="fixed inset-0 flex">
                <div x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="relative mr-16 flex w-full max-w-xs flex-1 shadow-2xl bg-white flex-col gap-y-5 overflow-y-auto px-6 pb-4">
                    <div class="flex h-16 shrink-0 items-center justify-between border-b border-gray-100">
                        <h1 class="text-2xl font-bold text-indigo-600">Zenroute<span class="text-gray-400 text-sm">V1</span></h1>
                        <button @click="sidebarOpen = false" class="text-gray-400 hover:text-gray-600 transition">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3 border border-gray-100">
                        <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name ?? 'User' }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email ?? 'user@email.com' }}</p>
                    </div>
                    <nav class="flex flex-1 flex-col mt-2">
                        <ul role="list" class="flex flex-1 flex-col gap-y-7">
                            <li>
                                <ul role="list" class="-mx-2 space-y-2">
                                    <li><a href="{{ route('jadwal.index') }}" class="text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition">Route Card (Dashboard)</a></li>
                                    <li><a href="{{ route('jadwal.tracking') }}" class="bg-indigo-50 text-indigo-700 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">Route Tracking Overview</a></li>
                                    <li><a href="{{ route('zen.index') }}" class="text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition">Mode Zen</a></li>
                                    <li><a href="{{ route('pengaturan.index') }}" class="text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition">Pengaturan</a></li>
                                    <li><a href="{{ route('panduan') }}" class="text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition">Panduan Aplikasi</a></li>
                                </ul>
                            </li>
                            <li class="mt-auto">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left -mx-2 flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 text-red-600 hover:bg-red-50 hover:text-red-700 transition">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>

        <main class="flex-1 flex flex-col h-screen overflow-hidden">
            
            <div class="sticky top-0 z-40 flex h-16 shrink-0 items-center gap-x-4 border-b border-gray-200 bg-white px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8">
                <button @click="sidebarOpen = true" type="button" class="-m-2.5 p-2.5 text-gray-600 hover:bg-gray-100 hover:text-indigo-600 rounded-md transition">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                </button>
                <div class="flex flex-1 gap-x-4 self-stretch items-center">
                    <div class="font-bold text-lg text-indigo-600">Zenroute V1</div>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-4 sm:p-8">
                
                <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
                    <h2 class="text-3xl font-bold text-gray-900">Route Tracking Overview</h2>
                    
                    <form method="GET" action="{{ route('jadwal.tracking') }}" class="flex flex-wrap items-center gap-2 bg-white p-2 rounded-lg shadow-sm w-full md:w-auto">
                        <input type="date" name="tanggal" value="{{ $tanggal_aktif }}" onchange="this.form.submit()" class="border-0 ring-1 ring-gray-200 rounded px-3 py-1.5 text-sm font-medium focus:ring-indigo-500 flex-1 md:flex-none">
                        <select name="rentang" onchange="this.form.submit()" class="border-0 ring-1 ring-gray-200 rounded px-3 py-1.5 text-sm font-medium focus:ring-indigo-500 cursor-pointer flex-1 md:flex-none">
                            <option value="harian" {{ $rentang == 'harian' ? 'selected' : '' }}>Harian (1 Hari)</option>
                            <option value="1_bulan" {{ $rentang == '1_bulan' ? 'selected' : '' }}>1 Bulan Terakhir</option>
                            <option value="3_bulan" {{ $rentang == '3_bulan' ? 'selected' : '' }}>3 Bulan Terakhir</option>
                            <option value="1_tahun" {{ $rentang == '1_tahun' ? 'selected' : '' }}>1 Tahun Terakhir</option>
                            <option value="3_tahun" {{ $rentang == '3_tahun' ? 'selected' : '' }}>3 Tahun Terakhir</option>
                            <option value="5_tahun" {{ $rentang == '5_tahun' ? 'selected' : '' }}>5 Tahun Terakhir</option>
                        </select>
                        <select name="prioritas" onchange="this.form.submit()" class="border-0 ring-1 ring-gray-200 rounded px-3 py-1.5 text-sm font-medium focus:ring-indigo-500 cursor-pointer flex-1 md:flex-none">
                            <option value="">Semua Prioritas</option>
                            @foreach($kustomisasis->where('tipe', 'prioritas') as $kp)
                                <option value="{{ $kp->nama }}" {{ isset($filter_prio) && $filter_prio == $kp->nama ? 'selected' : '' }}>Prioritas {{ $kp->nama }}</option>
                            @endforeach
                        </select>
                        <select name="jenis" onchange="this.form.submit()" class="border-0 ring-1 ring-gray-200 rounded px-3 py-1.5 text-sm font-medium focus:ring-indigo-500 cursor-pointer flex-1 md:flex-none">
                            <option value="">Semua Jenis</option>
                            @foreach($kustomisasis->where('tipe', 'jenis') as $kj)
                                <option value="{{ $kj->nama }}" {{ isset($filter_jenis) && $filter_jenis == $kj->nama ? 'selected' : '' }}>{{ ucfirst($kj->nama) }}</option>
                            @endforeach
                        </select>
                        @if(!empty($filter_prio) || !empty($filter_jenis))
                            <a href="{{ route('jadwal.tracking', ['tanggal' => $tanggal_aktif, 'rentang' => $rentang]) }}" class="text-sm text-red-500 hover:text-red-700 font-medium px-1 whitespace-nowrap transition-colors">Reset ×</a>
                        @endif
                    </form>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                    <div class="flex justify-between items-end mb-2">
                        <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wider">Progres Penyelesaian</h3>
                        <span class="text-3xl font-black text-indigo-600">{{ $persentase }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-4 mb-6">
                        <div class="bg-indigo-600 h-4 rounded-full transition-all duration-1000" style="width: {{ $persentase }}%"></div>
                    </div>
                    <div class="grid grid-cols-3 gap-3 md:gap-6 text-center">
                        <div class="bg-blue-50 p-3 rounded-lg"><p class="text-xs text-blue-600 font-bold">Total Kegiatan</p><p class="text-xl font-black text-blue-900">{{ $total }}</p></div>
                        <div class="bg-green-50 p-3 rounded-lg"><p class="text-xs text-green-600 font-bold">Selesai</p><p class="text-xl font-black text-green-900">{{ $selesai }}</p></div>
                        <div class="bg-orange-50 p-3 rounded-lg"><p class="text-xs text-orange-600 font-bold">Belum</p><p class="text-xl font-black text-orange-900">{{ $belum }}</p></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <h3 class="text-sm font-bold text-gray-700 border-b pb-2 mb-3">Distribusi Jenis Kegiatan</h3>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach($kustomisasis->where('tipe', 'jenis') as $kj)
                                <div class="flex justify-between text-sm"><span class="{{ $kj->warna_text }}">{{ ucfirst($kj->nama) }}:</span><span class="font-bold text-gray-700">{{ $stats_jenis->get(strtolower($kj->nama), 0) }}</span></div>
                            @endforeach
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <h3 class="text-sm font-bold text-gray-700 border-b pb-2 mb-3">Distribusi Prioritas Kegiatan</h3>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach($kustomisasis->where('tipe', 'prioritas') as $kp)
                                <div class="flex justify-between text-sm"><span class="{{ $kp->warna_text }} font-medium">Prio {{ $kp->nama }}:</span><span class="font-bold text-gray-700">{{ $stats_prioritas->get($kp->nama, 0) }}</span></div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <h2 class="text-xl font-bold text-gray-900 mb-4">Route Kegiatan ({{ $total }})</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                    @forelse($jadwals as $jadwal)
                        @php
                            // --- LOGIKA STATUS ---
                            $is_selesai = $jadwal->status === 'selesai';
                            $opacity_theme = $is_selesai ? 'opacity-50' : 'opacity-100';
                            $strike_theme = $is_selesai ? 'line-through text-gray-500' : '';
                            
                            // --- KALKULASI WAKTU & DURASI ---
                            $jam_db = (int) \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H');
                            $menit_db = (int) \Carbon\Carbon::parse($jadwal->jam_mulai)->format('i');
                            $durasi_asli = $jadwal->durasi_kegiatan;
                            
                            $total_menit = ($jam_db * 60) + $menit_db + $durasi_asli;
                            $jam_akhir = floor($total_menit / 60) % 24; 
                            $menit_akhir = $total_menit % 60;
                            $waktu_teks = sprintf('%02d:%02d - %02d:%02d', $jam_db, $menit_db, $jam_akhir, $menit_akhir);
                            if (($jam_db * 60) + $menit_db + $durasi_asli > (24 * 60)) { $waktu_teks .= ' (Esok)'; }

                            // --- LOGIKA WARNA (DINAMIS) ---
                            $k_jenis = $kustomisasis->where('tipe', 'jenis')->first(function($item) use ($jadwal) {
                                return strtolower($item->nama) === strtolower($jadwal->jenis_kegiatan);
                            });
                            $theme = [
                                'bg' => $k_jenis->warna_bg ?? 'bg-gray-100',
                                'border' => $k_jenis->warna_border ?? 'border-gray-400',
                                'text' => $k_jenis->warna_text ?? 'text-gray-900',
                                'label' => $k_jenis->warna_text ?? 'text-gray-700'
                            ];

                            $k_prio = $kustomisasis->where('tipe', 'prioritas')->first(function($item) use ($jadwal) {
                                return strtolower($item->nama) === strtolower((string)$jadwal->prioritas);
                            });
                            $prio_theme = $k_prio 
                                ? "{$k_prio->warna_bg} {$k_prio->warna_text} {$k_prio->warna_border}" 
                                : 'bg-gray-100 text-gray-700 border-gray-200';
                        @endphp

                        <div class="{{ $theme['bg'] }} border-l-4 {{ $is_selesai ? 'border-gray-300' : $theme['border'] }} rounded-lg p-3 flex flex-col gap-2 {{ $opacity_theme }} shadow-sm transition-all hover:shadow-md relative">
                            <div class="flex justify-between items-start">
                                <div class="flex items-center gap-2">
                                    <form action="{{ route('jadwal.toggleStatus', $jadwal->id_kegiatan) }}" method="POST" class="m-0 p-0">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="w-5 h-5 rounded-full border flex items-center justify-center transition-colors {{ $is_selesai ? 'bg-green-500 border-green-500 text-white' : 'border-gray-400 bg-white hover:border-indigo-500' }}">
                                            @if($is_selesai)
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                                            @endif
                                        </button>
                                    </form>
                                    <span class="text-[10px] font-bold uppercase tracking-wider {{ $is_selesai ? 'text-gray-500' : $theme['label'] }} {{ $strike_theme }}">{{ $jadwal->jenis_kegiatan }}</span>
                                </div>
                                <span class="text-[10px] font-bold border px-1.5 py-0.5 rounded {{ $prio_theme }} {{ $strike_theme }}">Prio {{ $jadwal->prioritas }}</span>
                            </div>
                            <p class="text-sm font-semibold {{ $is_selesai ? 'text-gray-500' : $theme['text'] }} {{ $strike_theme }} leading-tight truncate mt-1" title="{{ $jadwal->deskripsi }}">{{ $jadwal->deskripsi }}</p>
                            
                            <div class="flex items-center gap-1.5 text-[11px] text-gray-500 font-medium {{ $strike_theme }} mt-1 border-t {{ $theme['border'] }} border-opacity-20 pt-2">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span>{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }}</span>
                                <span class="mx-1">•</span>
                                <span>{{ $waktu_teks }} ({{ $durasi_asli }}m)</span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-1 md:col-span-3 text-center py-10 text-gray-400 bg-white rounded-lg border border-dashed">
                            Tidak ada catatan kegiatan dalam rentang waktu ini.
                        </div>
                    @endforelse
                </div>

            </div>
        </main>
    </div>
</body>
</html>