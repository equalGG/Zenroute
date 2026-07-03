<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Zenroute LiteV1 - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .grid-hour { height: 80px; border-bottom: 1px solid #f3f4f6; }
        .schedule-overlay { height: 1920px; } /* 24 jam x 80px */
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900" x-data="{ openSlideOver: {{ $errors->any() ? 'true' : 'false' }}, sidebarOpen: false, openEdit: false, editForm: { id: '', deskripsi: '', tanggal: '', jam: '', jam_selesai: '', prioritas: '', jenis: '' }, tambahForm: { jam: '', jam_selesai: '' }, kalkulasiDurasi(mulai, selesai) { if(!mulai || !selesai) return 0; let m = mulai.split(':'); let s = selesai.split(':'); let tM = parseInt(m[0])*60 + parseInt(m[1]); let tS = parseInt(s[0])*60 + parseInt(s[1]); if(tS < tM) tS += 24*60; return tS - tM; } }">
        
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
                        <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                    </div>
                    <nav class="flex flex-1 flex-col mt-2">
                        <ul role="list" class="flex flex-1 flex-col gap-y-7">
                            <li>
                                <ul role="list" class="-mx-2 space-y-2">
                                    <li><a href="{{ route('jadwal.index') }}" class="bg-indigo-50 text-indigo-700 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">Route Card (Dashboard)</a></li>
                                    <li><a href="{{ route('jadwal.tracking') }}" class="text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition">Route Tracking Overview</a></li>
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

            <div class="flex-1 overflow-y-auto p-4 sm:p-8 select-none">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-4">
                    <div>
                        <h2 class="text-3xl font-bold">Jadwal Harian</h2>
                        <div class="flex items-center gap-3 mt-2">
                            <a href="{{ route('jadwal.index', ['tanggal' => \Carbon\Carbon::parse($tanggal_aktif)->subDay()->format('Y-m-d')]) }}" class="p-1 rounded-full hover:bg-gray-200 text-gray-500 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            </a>
                            <p class="text-indigo-600 font-semibold">{{ \Carbon\Carbon::parse($tanggal_aktif)->locale('id')->translatedFormat('l, d F Y') }}</p>
                            <a href="{{ route('jadwal.index', ['tanggal' => \Carbon\Carbon::parse($tanggal_aktif)->addDay()->format('Y-m-d')]) }}" class="p-1 rounded-full hover:bg-gray-200 text-gray-500 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                            <form action="{{ route('jadwal.index') }}" method="GET" class="ml-2">
                                <input type="date" name="tanggal" value="{{ $tanggal_aktif }}" onchange="this.form.submit()" class="text-sm border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 py-1 cursor-pointer">
                            </form>
                        </div>
                    </div>
                    <button @click="openSlideOver = true" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-full font-semibold transition shadow-lg whitespace-nowrap w-full sm:w-auto">
                        + Tambah Kegiatan
                    </button>
                </div>

                <form action="{{ route('jadwal.index') }}" method="GET" class="flex flex-wrap items-center gap-3 mb-6">
                    <input type="hidden" name="tanggal" value="{{ $tanggal_aktif }}">

                    <select name="prioritas" onchange="this.form.submit()" class="bg-white border border-gray-200 rounded-lg text-sm text-gray-600 px-4 py-2 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 cursor-pointer">
                        <option value="">Semua Prioritas</option>
                        @foreach($kustomisasis->where('tipe', 'prioritas') as $kp)
                            <option value="{{ $kp->nama }}" {{ isset($filter_prio) && $filter_prio == $kp->nama ? 'selected' : '' }}>Prioritas {{ $kp->nama }}</option>
                        @endforeach
                    </select>

                    <select name="jenis" onchange="this.form.submit()" class="bg-white border border-gray-200 rounded-lg text-sm text-gray-600 px-4 py-2 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 cursor-pointer">
                        <option value="">Semua Jenis</option>
                        @foreach($kustomisasis->where('tipe', 'jenis') as $kj)
                            <option value="{{ $kj->nama }}" {{ isset($filter_jenis) && $filter_jenis == $kj->nama ? 'selected' : '' }}>{{ ucfirst($kj->nama) }}</option>
                        @endforeach
                    </select>

                    @if(!empty($filter_prio) || !empty($filter_jenis))
                        <a href="{{ route('jadwal.index', ['tanggal' => $tanggal_aktif]) }}" class="text-sm text-red-600 hover:text-red-800 font-medium px-2 transition-colors">Reset Filter x</a>
                    @endif
                </form>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-12">
                    <div class="flex border-b border-gray-100 bg-gray-50 text-xs font-semibold text-gray-400 uppercase">
                        <div class="w-14 sm:w-20 p-4 text-center shrink-0">Jam</div>
                        <div class="flex-1 p-4 border-l border-gray-100">Aktivitas</div>
                    </div>
                    
                    <div class="relative schedule-overlay" id="schedule-container">
                        <div class="absolute inset-0 pointer-events-none z-0">
                            @for ($i = 0; $i <= 23; $i++)
                            <div class="flex grid-hour">
                                <div class="w-14 sm:w-20 flex justify-center pt-2 text-xs sm:text-sm text-gray-400 shrink-0">{{ sprintf('%02d:00', $i) }}</div>
                                <div class="flex-1 border-l border-gray-100"></div>
                            </div>
                            @endfor
                        </div>

                        <div class="absolute inset-0 z-10 flex">
                            <div class="w-14 sm:w-20 shrink-0"></div> 
                            <div class="flex-1 relative pr-2 sm:pr-4">
                                @foreach($jadwals as $jadwal)
                                    @php
                                        $jam_db = (int) \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H');
                                        $menit_db = (int) \Carbon\Carbon::parse($jadwal->jam_mulai)->format('i');
                                        $durasi_asli = $jadwal->durasi_kegiatan;
                                        
                                        $menit_mulai_total = ($jam_db * 60) + $menit_db;
                                        $is_dari_kemarin = ($jadwal->tanggal === \Carbon\Carbon::parse($tanggal_aktif)->subDay()->format('Y-m-d'));
                                        
                                        if ($is_dari_kemarin) {
                                            $top_px = 0;
                                            $menit_sisa = ($menit_mulai_total + $durasi_asli) - 1440;
                                            $height_px = ($menit_sisa / 60) * 80;
                                            $jam_akhir = floor($menit_sisa / 60) % 24;
                                            $menit_akhir = $menit_sisa % 60;
                                            $waktu_teks = sprintf('%02d:%02d(kemarin) - %02d:%02d', $jam_db, $menit_db, $jam_akhir, $menit_akhir);
                                        } else {
                                            // Kartu normal hari ini
                                            $top_px = ($jam_db * 80) + ($menit_db / 60 * 80);
                                            
                                            if (($menit_mulai_total + $durasi_asli) > 1440) {
                                                // Potong visual kartu agar pas berakhir di tengah malam (24:00)
                                                $menit_hari_ini = 1440 - $menit_mulai_total;
                                                $height_px = ($menit_hari_ini / 60) * 80;
                                            } else {
                                                $height_px = ($durasi_asli / 60) * 80;
                                            }
                                            
                                            $total_menit = $menit_mulai_total + $durasi_asli;
                                            $jam_akhir = floor($total_menit / 60) % 24; 
                                            $menit_akhir = $total_menit % 60;
                                            $waktu_teks = sprintf('%02d:%02d - %02d:%02d', $jam_db, $menit_db, $jam_akhir, $menit_akhir);
                                            if ($total_menit > 1440) { $waktu_teks .= ' (Esok)'; }
                                        }

                                        $is_selesai = $jadwal->status === 'selesai';
                                        $opacity_theme = $is_selesai ? 'opacity-50 hover:opacity-75' : 'opacity-100';
                                        $strike_theme = $is_selesai ? 'line-through text-gray-500' : '';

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
                                        $prio_theme = $k_prio ? "{$k_prio->warna_bg} {$k_prio->warna_text} {$k_prio->warna_border}" : 'bg-gray-100 text-gray-700 border-gray-200';
                                    @endphp

                                    <div data-id="{{ $jadwal->id_kegiatan }}"
                                        @if($is_dari_kemarin)
                                            @click='if(!window.isDraggingCard) { window.location.href = "{{ route("jadwal.index", ["tanggal" => $jadwal->tanggal]) }}" }'
                                        @else
                                            @click='if(!window.isDraggingCard) { openEdit = true; editForm = { id: "{{ $jadwal->id_kegiatan }}", deskripsi: {!! json_encode($jadwal->deskripsi) !!}, tanggal: "{{ $jadwal->tanggal }}", jam: "{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format("H:i") }}", jam_selesai: "{{ sprintf("%02d:%02d", $jam_akhir, $menit_akhir) }}", prioritas: "{{ $jadwal->prioritas }}", jenis: "{{ $jadwal->jenis_kegiatan }}" } }'
                                        @endif
                                         class="activity-card absolute left-1 right-1 sm:left-2 sm:right-2 {{ $theme['bg'] }} border-l-4 {{ $theme['border'] }} p-1 sm:p-2 rounded shadow-sm cursor-grab active:cursor-grabbing hover:shadow-md transition-all flex flex-col overflow-hidden group {{ $opacity_theme }}" 
                                         style="top: {{ $top_px }}px; height: {{ $height_px }}px;">
                                        
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-4 w-full h-full relative z-10 select-none">
                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <form action="{{ route('jadwal.toggleStatus', $jadwal->id_kegiatan) }}" method="POST" @click.stop class="m-0 p-0 flex items-center">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="w-3.5 h-3.5 sm:w-4 sm:h-4 rounded-full border flex items-center justify-center transition-colors shadow-sm {{ $is_selesai ? 'bg-green-500 border-green-500 text-white' : 'border-gray-400 bg-white hover:border-indigo-500' }}">
                                                        @if($is_selesai) <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg> @endif
                                                    </button>
                                                </form>
                                                <span class="text-[9px] sm:text-[11px] font-bold {{ $theme['label'] }} uppercase tracking-wider {{ $strike_theme }} truncate max-w-[60px] sm:max-w-none">{{ $jadwal->jenis_kegiatan }}</span>
                                            </div>
                                            
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs sm:text-sm font-semibold {{ $theme['text'] }} leading-tight truncate {{ $strike_theme }}">{{ $jadwal->deskripsi }}</p>
                                            </div>
                                            
                                            <div class="flex items-center justify-between sm:justify-end gap-1.5 shrink-0">
                                                <span class="text-[9px] sm:text-[10px] {{ $theme['label'] }} font-medium {{ $strike_theme }}">{{ $waktu_teks }} ({{ $durasi_asli }}m)</span>
                                                <span class="text-[9px] sm:text-[10px] font-bold border px-1 sm:px-1.5 py-0.5 rounded shadow-sm {{ $prio_theme }} {{ $strike_theme }} whitespace-nowrap">Prio {{ $jadwal->prioritas }}</span>
                                            </div>
                                        </div>
                                        
                                        @if($is_dari_kemarin)
                                            <div class="absolute top-1 right-1 text-[8px] bg-indigo-100 text-indigo-600 font-bold px-1.5 py-0.5 rounded-full pointer-events-none">
                                                ← Lanjutan
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div x-show="openSlideOver" class="relative z-50" aria-labelledby="slide-over-title" role="dialog" aria-modal="true" x-cloak>
        <div x-show="openSlideOver" x-transition:opacity class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm" @click="openSlideOver = false"></div>
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute inset-0 overflow-hidden">
                <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                    <div x-show="openSlideOver" x-transition:enter="transform transition ease-in-out duration-500 sm:duration-700" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transform transition ease-in-out duration-500 sm:duration-700" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="pointer-events-auto w-screen max-w-md">
                        <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-2xl">
                            <div class="bg-white px-4 py-6 sm:px-6 border-b border-gray-200">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-lg font-semibold leading-6 text-gray-900">Tambah Kegiatan Baru</h2>
                                    <button type="button" @click="openSlideOver = false" class="relative rounded-md bg-white text-gray-400 hover:text-gray-600 transition">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </div>
                            </div>
                            <div class="relative flex-1 px-4 py-6 sm:px-6">
                               @if($errors->any())
    <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3">
        <p class="text-sm font-semibold text-red-700 mb-1">Gagal menyimpan kegiatan:</p>
        <ul class="text-xs text-red-600 list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form action="{{ route('jadwal.store') }}" method="POST" class="space-y-6">
    @csrf
    <div>
        <label class="block text-sm font-medium leading-6 text-gray-900">Nama/Deskripsi</label>
        <input type="text" name="deskripsi" value="{{ old('deskripsi') }}" class="mt-2 block w-full rounded-md border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm" required>
        @error('deskripsi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium leading-6 text-gray-900">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', $tanggal_aktif) }}" class="mt-2 block w-full rounded-md border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm" required>
            @error('tanggal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium leading-6 text-gray-900">Prioritas</label>
            <select name="prioritas" class="mt-2 block w-full rounded-md border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
                @foreach($kustomisasis->where('tipe', 'prioritas') as $kp)
                    <option value="{{ $kp->nama }}" {{ old('prioritas') == $kp->nama ? 'selected' : '' }}>Prioritas {{ $kp->nama }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium leading-6 text-gray-900">Jam Mulai</label>
            <input type="time" name="jam" x-model="tambahForm.jam" value="{{ old('jam') }}" class="mt-2 block w-full rounded-md border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm" required>
            @error('jam') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium leading-6 text-gray-900">Jam Selesai <span class="text-indigo-600 font-bold ml-1" x-text="'(' + kalkulasiDurasi(tambahForm.jam, tambahForm.jam_selesai) + ' mnt)'"></span></label>
            <input type="time" name="jam_selesai" x-model="tambahForm.jam_selesai" value="{{ old('jam_selesai') }}" class="mt-2 block w-full rounded-md border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm" required>
            @error('jam_selesai') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium leading-6 text-gray-900">Jenis Kegiatan</label>
        <select name="jenis_kegiatan" class="mt-2 block w-full rounded-md border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
            @foreach($kustomisasis->where('tipe', 'jenis') as $kj)
                <option value="{{ $kj->nama }}" {{ old('jenis_kegiatan') == $kj->nama ? 'selected' : '' }}>{{ ucfirst($kj->nama) }}</option>
            @endforeach
        </select>
    </div>
                                    
                                    <div class="flex justify-end gap-3 pt-6 border-t border-gray-100 mt-8">
                                        <button type="button" @click="openSlideOver = false" class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Batal</button>
                                        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Simpan</button>
                                    </div>
                                </form>
                            </div> </div> </div>
                </div>
            </div>
        </div>
    </div>

    <div x-show="openEdit" class="relative z-50" role="dialog" aria-modal="true" x-cloak>
        <div x-show="openEdit" x-transition:opacity class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm" @click="openEdit = false"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="openEdit" x-transition class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                    
                    <form id="edit-form" :action="'/jadwal/' + editForm.id" method="POST">
                        @csrf @method('PUT')
                        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                            <h3 class="text-lg font-semibold leading-6 text-gray-900 mb-4">Edit Kegiatan</h3>
                            <div class="space-y-4">
                                <div><label class="block text-sm font-medium leading-6 text-gray-900">Nama/Deskripsi</label><input type="text" name="deskripsi" x-model="editForm.deskripsi" class="mt-2 block w-full rounded-md border-0 py-1.5 px-3 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm" required></div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div><label class="block text-sm font-medium leading-6 text-gray-900">Tanggal</label><input type="date" name="tanggal" x-model="editForm.tanggal" class="mt-2 block w-full rounded-md border-0 py-1.5 px-3 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm" required></div>
                                    <div><label class="block text-sm font-medium leading-6 text-gray-900">Prioritas</label>
                                        <select name="prioritas" x-model="editForm.prioritas" class="mt-2 block w-full rounded-md border-0 py-1.5 px-3 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
                                            @foreach($kustomisasis->where('tipe', 'prioritas') as $kp)
                                                <option value="{{ $kp->nama }}">Prioritas {{ $kp->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div><label class="block text-sm font-medium leading-6 text-gray-900">Jam Mulai</label><input type="time" name="jam" x-model="editForm.jam" class="mt-2 block w-full rounded-md border-0 py-1.5 px-3 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm" required></div>
                                    <div>
                                        <label class="block text-sm font-medium leading-6 text-gray-900">Jam Selesai <span class="text-indigo-600 font-bold ml-1" x-text="'(' + kalkulasiDurasi(editForm.jam, editForm.jam_selesai) + ' mnt)'"></span></label>
                                        <input type="time" name="jam_selesai" x-model="editForm.jam_selesai" class="mt-2 block w-full rounded-md border-0 py-1.5 px-3 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm" required>
                                    </div>
                                </div>
                                
                                <div><label class="block text-sm font-medium leading-6 text-gray-900">Jenis Kegiatan</label>
                                    <select name="jenis_kegiatan" x-model="editForm.jenis" class="mt-2 block w-full rounded-md border-0 py-1.5 px-3 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
                                        @foreach($kustomisasis->where('tipe', 'jenis') as $kj)
                                            <option value="{{ $kj->nama }}">{{ ucfirst($kj->nama) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                    </form>
                    
                    <form id="duplicate-form" action="{{ route('jadwal.store') }}" method="POST" class="hidden">
                        @csrf
                        <input type="hidden" name="deskripsi" :value="editForm.deskripsi">
                        <input type="hidden" name="tanggal" :value="editForm.tanggal">
                        <input type="hidden" name="jam" :value="editForm.jam">
                        <input type="hidden" name="jam_selesai" :value="editForm.jam_selesai">
                        <input type="hidden" name="prioritas" :value="editForm.prioritas">
                        <input type="hidden" name="jenis_kegiatan" :value="editForm.jenis">
                    </form>

                    <form id="delete-form" :action="'/jadwal/' + editForm.id" method="POST" class="hidden">@csrf @method('DELETE')</form>

                    <div class="bg-gray-50 px-4 py-3 flex flex-wrap gap-2 justify-between sm:px-6">
                        <div class="flex gap-2">
                            <button type="submit" form="delete-form" onclick="return confirm('Yakin hapus?')" class="rounded-md bg-red-100 px-3 py-2 text-sm font-semibold text-red-700 shadow-sm hover:bg-red-200">Hapus</button>
                            <button type="submit" form="duplicate-form" class="rounded-md bg-blue-100 px-3 py-2 text-sm font-semibold text-blue-700 shadow-sm hover:bg-blue-200">Duplikat ke Hari/Jam Ini</button>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" @click="openEdit = false" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Batal</button>
                            <button type="submit" form="edit-form" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Simpan Edit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.isDraggingCard = false;

        document.addEventListener('DOMContentLoaded', () => {
            const container = document.getElementById('schedule-container');
            if(!container) return;

            let isResizing = false, isDragging = false;
            let activeCard = null, startY = 0, startTop = 0, startHeight = 0;

            container.addEventListener('mousedown', (e) => {
                if(e.target.classList.contains('resizer')) {
                    isResizing = true;
                    activeCard = e.target.closest('.activity-card');
                    startY = e.clientY;
                    startHeight = parseFloat(activeCard.style.height);
                    e.stopPropagation();
                    return;
                }
                const card = e.target.closest('.activity-card');
                if(card) {
                    isDragging = true;
                    window.isDraggingCard = false;
                    activeCard = card;
                    startY = e.clientY;
                    startTop = parseFloat(activeCard.style.top);
                }
            });

            document.addEventListener('mousemove', (e) => {
                if(!activeCard) return;
                const deltaY = e.clientY - startY;
                
                // Mencegah klik tidak sengaja jika mouse bergeser lebih dari 3 pixel
                if(Math.abs(deltaY) > 3) window.isDraggingCard = true; 

                if(isResizing) {
                    let newHeight = startHeight + deltaY;
                    newHeight = Math.max(20, Math.round(newHeight / 20) * 20); // Snap 15 menit (20px)
                    activeCard.style.height = newHeight + 'px';
                } else if (isDragging) {
                    let newTop = startTop + deltaY;
                    newTop = Math.max(0, Math.round(newTop / 20) * 20); // Snap 15 menit
                    activeCard.style.top = newTop + 'px';
                }
            });

            document.addEventListener('mouseup', (e) => {
                if(activeCard && window.isDraggingCard) {
                    const top = parseFloat(activeCard.style.top);
                    const height = parseFloat(activeCard.style.height);
                    
                    // Kalkulasi pixel kembali menjadi Waktu (80px = 60 menit -> 1px = 0.75 menit)
                    const totalMinutes = Math.round(top * 0.75);
                    const newDuration = Math.round(height * 0.75);
                    
                    const newHour = Math.floor(totalMinutes / 60);
                    const newMinute = totalMinutes % 60;
                    const timeString = `${String(newHour).padStart(2, '0')}:${String(newMinute).padStart(2, '0')}`;
                    
                    const id = activeCard.dataset.id;
                    
                    // Kirim data ke backend secara diam-diam
                    fetch(`/jadwal/${id}/waktu`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ jam_mulai: timeString, durasi_kegiatan: newDuration })
                    }).then(() => window.location.reload());
                }
                
                isResizing = false; isDragging = false; activeCard = null;
                setTimeout(() => { window.isDraggingCard = false; }, 50);
            });
        });
    </script>
</body>
</html>