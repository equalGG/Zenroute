<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zenroute LiteV1 - Mode Zen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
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
                        <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                    </div>
                    <nav class="flex flex-1 flex-col mt-2">
                        <ul role="list" class="flex flex-1 flex-col gap-y-7">
                            <li>
                                <ul role="list" class="-mx-2 space-y-2">
                                    <li><a href="{{ route('jadwal.index') }}" class="text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition">Route Card (Dashboard)</a></li>
                                    <li><a href="{{ route('jadwal.tracking') }}" class="text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition">Route Tracking Overview</a></li>
                                    <li><a href="{{ route('zen.index') }}" class="bg-indigo-50 text-indigo-700 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold">Mode Zen</a></li>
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
                <div class="max-w-4xl mx-auto">
                    <h2 class="text-3xl font-bold mb-2">Mode Zen</h2>
                    <p class="text-gray-500 text-sm mb-8">Atur rentang waktu fokus, daftar situs yang ingin dihindari, dan dapatkan notifikasi saat waktunya habis.</p>

                    @if (session('success_zen'))
                        <div class="mb-6 rounded-md bg-green-50 border border-green-200 p-3 text-sm text-green-700">
                            {{ session('success_zen') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="mb-6 rounded-md bg-red-50 border border-red-200 p-3">
                            <ul class="text-xs text-red-600 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
                        <div class="p-6 flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Status Mode Zen</h3>
                                <p class="mt-1 text-sm text-gray-500">
                                    @if($setting && $setting->status)
                                        <span class="text-indigo-600 font-semibold">Aktif</span> — {{ \Carbon\Carbon::parse($setting->waktu_mulai)->format('H:i') }} s/d {{ \Carbon\Carbon::parse($setting->waktu_selesai)->format('H:i') }}
                                    @else
                                        <span class="text-gray-400">Nonaktif</span>
                                    @endif
                                </p>
                            </div>
                            <form action="{{ route('zen.toggleStatus') }}" method="POST">
                                @csrf
                                <button type="submit" class="px-5 py-2.5 rounded-lg font-semibold text-sm transition {{ $setting && $setting->status ? 'bg-red-50 text-red-600 hover:bg-red-100' : 'bg-indigo-600 text-white hover:bg-indigo-700' }}">
                                    {{ $setting && $setting->status ? 'Nonaktifkan' : 'Aktifkan Mode Zen' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900">Rentang Waktu</h3>
                            <p class="mt-1 text-sm text-gray-500">Tentukan jam mulai dan selesai Mode Zen setiap harinya.</p>
                        </div>
                        <form action="{{ route('zen.updateSetting') }}" method="POST" class="p-6">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Jam Mulai</label>
                                    <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai', $setting->waktu_mulai ?? '') }}" required class="block w-full rounded-md border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Jam Selesai</label>
                                    <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai', $setting->waktu_selesai ?? '') }}" required class="block w-full rounded-md border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
                                </div>
                            </div>
                            <button type="submit" class="bg-indigo-600 text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm">Simpan Rentang Waktu</button>
                        </form>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900">Daftar Situs yang Dihindari</h3>
                            <p class="mt-1 text-sm text-gray-500">Situs-situs ini akan ditandai selama Mode Zen aktif.</p>
                        </div>
                        <div class="p-6">
                            <form action="{{ route('zen.storeSite') }}" method="POST" class="flex gap-3 mb-6">
                                @csrf
                                <input type="text" name="url" placeholder="contoh: youtube.com" required class="flex-1 rounded-md border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
                                <button type="submit" class="bg-indigo-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm whitespace-nowrap">+ Tambah</button>
                            </form>

                            @if($blockedSites->isEmpty())
                                <p class="text-sm text-gray-400 text-center py-4">Belum ada situs yang ditambahkan.</p>
                            @else
                                <ul class="divide-y divide-gray-100">
                                    @foreach($blockedSites as $site)
                                        <li class="flex items-center justify-between py-3">
                                            <span class="text-sm text-gray-800">{{ $site->url }}</span>
                                            <form action="{{ route('zen.destroySite', $site->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium">Hapus</button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </main>
    </div>

    @if($setting && $setting->status)
    <script>
        const waktuSelesai = "{{ \Carbon\Carbon::parse($setting->waktu_selesai)->format('H:i') }}";
        let notifTerkirim = false;

        if ('Notification' in window && Notification.permission !== 'denied') {
            Notification.requestPermission();
        }

        function cekWaktuZen() {
            const sekarang = new Date();
            const jamSekarang = String(sekarang.getHours()).padStart(2, '0') + ':' + String(sekarang.getMinutes()).padStart(2, '0');

            if (jamSekarang >= waktuSelesai && !notifTerkirim) {
                notifTerkirim = true;
                if ('Notification' in window && Notification.permission === 'granted') {
                    new Notification('Mode Zen Selesai', {
                        body: 'Waktu Mode Zen kamu sudah habis. Saatnya kembali ke aktivitas normal!',
                        icon: ''
                    });
                }
            }
        }

        setInterval(cekWaktuZen, 30000);
        cekWaktuZen();
    </script>
    @endif
</body>
</html>