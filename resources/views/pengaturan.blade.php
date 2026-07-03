<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zenroute LiteV1 - Pengaturan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900" x-data="{ sidebarOpen: false, editKustomOpen: false, kForm: { id: '', tipe: '', nama: '', warna: '' } }">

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
                                    <li><a href="{{ route('zen.index') }}" class="text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition">Mode Zen</a></li>
                                    <li><a href="{{ route('pengaturan.index') }}" class="bg-indigo-50 text-indigo-700 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition">Pengaturan</a></li>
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
                    <h2 class="text-3xl font-bold mb-8">Pengaturan Akun</h2>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900">Informasi Profil</h3>
                            <p class="mt-1 text-sm text-gray-500">Perbarui nama dan alamat email akun Anda.</p>
                        </div>
                        <div class="p-6">
                            @if(session('success_profile'))
                                <div class="mb-4 p-4 rounded-md bg-green-50 border border-green-200 text-green-700 text-sm font-medium">{{ session('success_profile') }}</div>
                            @endif
                            <form action="{{ route('pengaturan.profile') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                    <div>
                                        <label class="block text-sm font-medium leading-6 text-gray-900">Nama Lengkap</label>
                                        <input type="text" name="name" value="{{ Auth::user()->name }}" class="mt-2 block w-full rounded-md border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium leading-6 text-gray-900">Alamat Email</label>
                                        <input type="email" name="email" value="{{ Auth::user()->email }}" readonly class="mt-2 block w-full rounded-md border-0 py-2 px-3 text-gray-500 bg-gray-100 shadow-sm ring-1 ring-inset ring-gray-300 cursor-not-allowed sm:text-sm">
                                    </div>
                                </div>
                                <div class="mt-6 flex justify-end">
                                    <button type="submit" class="rounded-md bg-indigo-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">Simpan Profil</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900">Ubah Password</h3>
                            <p class="mt-1 text-sm text-gray-500">Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman.</p>
                        </div>
                        <div class="p-6">
                            @if(session('success_password'))
                                <div class="mb-4 p-4 rounded-md bg-green-50 border border-green-200 text-green-700 text-sm font-medium">{{ session('success_password') }}</div>
                            @endif
                            @error('current_password')
                                <div class="mb-4 p-4 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm font-medium">{{ $message }}</div>
                            @enderror
                            @error('password')
                                <div class="mb-4 p-4 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm font-medium">{{ $message }}</div>
                            @enderror
                            
                            <form action="{{ route('pengaturan.password') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="space-y-6 max-w-md">
                                    <div>
                                        <label class="block text-sm font-medium leading-6 text-gray-900">Password Saat Ini</label>
                                        <input type="password" name="current_password" class="mt-2 block w-full rounded-md border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium leading-6 text-gray-900">Password Baru</label>
                                        <input type="password" name="password" class="mt-2 block w-full rounded-md border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium leading-6 text-gray-900">Konfirmasi Password Baru</label>
                                        <input type="password" name="password_confirmation" class="mt-2 block w-full rounded-md border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm" required>
                                    </div>
                                </div>
                                <div class="mt-6 flex justify-start">
                                    <button type="submit" class="rounded-md bg-gray-900 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-800 transition">Ubah Password</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-900">Kustomisasi Label & Warna</h3>
                            <p class="mt-1 text-sm text-gray-500">Buat jenis kegiatan dan tingkat prioritas Anda sendiri beserta warnanya.</p>
                        </div>
                        <div class="p-6">
                            @if(session('success_kustom'))
                                <div class="mb-4 p-4 rounded-md bg-green-50 border border-green-200 text-green-700 text-sm font-medium">{{ session('success_kustom') }}</div>
                            @endif
                            
                            <form action="{{ route('kustomisasi.store') }}" method="POST" class="bg-gray-50 p-4 rounded-xl border border-gray-200 mb-6">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Tipe</label>
                                        <select name="tipe" class="mt-1 block w-full rounded-md border-0 py-2 px-3 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
                                            <option value="jenis">Jenis Kegiatan</option>
                                            <option value="prioritas">Prioritas</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Nama / Angka Label</label>
                                        <input type="text" name="nama" placeholder="Contoh: Belanja / 5" required class="mt-1 block w-full rounded-md border-0 py-2 px-3 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Tema Warna</label>
                                        <select name="warna" class="mt-1 block w-full rounded-md border-0 py-2 px-3 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
                                            <option value="red">Merah</option><option value="orange">Oranye</option>
                                            <option value="yellow">Kuning</option><option value="green">Hijau</option>
                                            <option value="blue">Biru</option><option value="indigo">Nila (Indigo)</option>
                                            <option value="purple">Ungu</option><option value="pink">Pink</option>
                                            <option value="gray">Abu-abu</option>
                                        </select>
                                    </div>
                                    <div>
                                        <button type="submit" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">Tambahkan</button>
                                    </div>
                                </div>
                            </form>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h4 class="font-bold text-gray-700 mb-3 text-sm">Jenis Kegiatan Kustom</h4>
                                    <div class="space-y-2">
                                        @forelse($kustomisasis->where('tipe', 'jenis') as $k)
                                            <div class="flex items-center justify-between p-3 rounded-lg border {{ $k->warna_border }} {{ $k->warna_bg }}">
                                                <span class="text-sm font-bold uppercase {{ $k->warna_text }}">{{ $k->nama }}</span>
                                                <div class="flex items-center gap-2 m-0 p-0">
                                                    <button type="button" @click="editKustomOpen = true; kForm = { id: '{{ $k->id }}', tipe: 'Jenis Kegiatan', nama: '{{ $k->nama }}', warna: '{{ explode('-', $k->warna_bg)[1] ?? 'gray' }}' }" class="{{ $k->warna_text }} hover:opacity-75" title="Edit">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                    </button>
                                                    <form action="{{ route('kustomisasi.destroy', $k->id) }}" method="POST" class="m-0 p-0" onsubmit="return confirm('Hapus label ini?');">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="{{ $k->warna_text }} hover:opacity-75" title="Hapus"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                                                    </form>
                                                </div>
                                            </div>
                                        @empty
                                            <p class="text-xs text-gray-400 italic">Belum ada jenis kegiatan kustom.</p>
                                        @endforelse
                                    </div>
                                </div>

                                <div>
                                    <h4 class="font-bold text-gray-700 mb-3 text-sm">Prioritas Kustom</h4>
                                    <div class="space-y-2">
                                        @forelse($kustomisasis->where('tipe', 'prioritas') as $k)
                                            <div class="flex items-center justify-between p-3 rounded-lg border {{ $k->warna_border }} {{ $k->warna_bg }}">
                                                <span class="text-sm font-bold {{ $k->warna_text }}">Prio: {{ $k->nama }}</span>
                                                <div class="flex items-center gap-2 m-0 p-0">
                                                    <button type="button" @click="editKustomOpen = true; kForm = { id: '{{ $k->id }}', tipe: 'Prioritas', nama: '{{ $k->nama }}', warna: '{{ explode('-', $k->warna_bg)[1] ?? 'gray' }}' }" class="{{ $k->warna_text }} hover:opacity-75" title="Edit">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                    </button>
                                                    <form action="{{ route('kustomisasi.destroy', $k->id) }}" method="POST" class="m-0 p-0" onsubmit="return confirm('Hapus label ini?');">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="{{ $k->warna_text }} hover:opacity-75" title="Hapus"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                                                    </form>
                                                </div>
                                            </div>
                                        @empty
                                            <p class="text-xs text-gray-400 italic">Belum ada prioritas kustom.</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div x-show="editKustomOpen" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-cloak>
                        <div x-show="editKustomOpen" x-transition:opacity class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="editKustomOpen = false"></div>
                        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                                <div x-show="editKustomOpen" x-transition class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md">
                                    <form :action="'/kustomisasi/' + kForm.id" method="POST">
                                        @csrf @method('PUT')
                                        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                                            <h3 class="text-lg font-semibold leading-6 text-gray-900 mb-4">Edit <span x-text="kForm.tipe"></span></h3>
                                            <div class="space-y-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700">Nama Label</label>
                                                    <input type="text" name="nama" x-model="kForm.nama" required class="mt-1 block w-full rounded-md border-0 py-2 px-3 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700">Tema Warna</label>
                                                    <select name="warna" x-model="kForm.warna" class="mt-1 block w-full rounded-md border-0 py-2 px-3 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
                                                        <option value="red">Merah</option><option value="orange">Oranye</option>
                                                        <option value="yellow">Kuning</option><option value="green">Hijau</option>
                                                        <option value="blue">Biru</option><option value="indigo">Nila (Indigo)</option>
                                                        <option value="purple">Ungu</option><option value="pink">Pink</option>
                                                        <option value="gray">Abu-abu</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                                            <button type="submit" class="inline-flex w-full justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:ml-3 sm:w-auto">Simpan Perubahan</button>
                                            <button type="button" @click="editKustomOpen = false" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>