<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan Aplikasi - Zenroute LiteV1</title>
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
                        <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name ?? 'User' }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email ?? 'email@user.com' }}</p>
                    </div>
                    <nav class="flex flex-1 flex-col mt-2">
                        <ul role="list" class="flex flex-1 flex-col gap-y-7">
                            <li>
                                <ul role="list" class="-mx-2 space-y-2">
                                    <li><a href="{{ route('jadwal.index') }}" class="text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition">Route Card (Dashboard)</a></li>
                                    <li><a href="{{ route('jadwal.tracking') }}" class="text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition">Route Tracking Overview</a></li>
                                    <li><a href="{{ route('zen.index') }}" class="text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition">Mode Zen</a></li>
                                    <li><a href="{{ route('pengaturan.index') }}" class="text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition">Pengaturan</a></li>
                                    <li><a href="{{ route('panduan') }}" class="bg-indigo-50 text-indigo-700 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition">Panduan Aplikasi</a></li>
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

            <div class="flex-1 overflow-y-auto p-4 sm:p-8 bg-white">
                <div class="max-w-4xl mx-auto">
                    
                    <div class="mb-10 text-center">
                        <h2 class="text-3xl font-black text-gray-900 mb-3">Panduan Penggunaan Zenroute</h2>
                        <p class="text-gray-500">Pelajari cara memaksimalkan produktivitas Anda menggunakan seluruh fitur aplikasi.</p>
                    </div>

                    <div class="space-y-4">
                        
                        <div x-data="{ expanded: false }" class="border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow transition-shadow">
                            <button @click="expanded = !expanded" class="w-full flex items-center justify-between p-5 bg-gray-50 hover:bg-indigo-50 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">1</div>
                                    <h3 class="text-lg font-bold text-gray-800 text-left">Route Card (Manajemen Jadwal Harian)</h3>
                                </div>
                                <svg :class="expanded ? 'rotate-180' : ''" class="w-5 h-5 text-gray-500 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </button>
                            <div x-show="expanded" x-collapse class="p-5 border-t border-gray-200 bg-white leading-relaxed text-gray-600">
                                <ul class="list-disc pl-5 space-y-2">
                                    <li><strong>Menambahkan Kegiatan:</strong> Klik tombol biru <span class="bg-indigo-600 text-white px-2 py-0.5 rounded text-xs">+ Tambah Kegiatan</span> di sudut kanan atas halaman Route Card. Isi nama, rentang waktu, dan pilih prioritasnya.</li>
                                    <li><strong>Menandai Selesai:</strong> Klik tombol lingkaran kosong (bulat) di sisi kiri setiap kartu aktivitas untuk mencoret dan menandai aktivitas tersebut sudah diselesaikan.</li>
                                    <li><strong>Mengedit Kegiatan:</strong> Klik sembarang area kosong pada kartu aktivitas yang sudah Anda buat, form edit akan otomatis terbuka.</li>
                                    <li><strong>Navigasi Hari:</strong> Gunakan panah Kiri/Kanan atau ikon Kalender di sebelah judul hari untuk melihat jadwal Anda di hari kemarin atau hari esok.</li>
                                </ul>
                            </div>
                        </div>

                        <div x-data="{ expanded: false }" class="border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow transition-shadow">
                            <button @click="expanded = !expanded" class="w-full flex items-center justify-between p-5 bg-gray-50 hover:bg-green-50 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-bold">2</div>
                                    <h3 class="text-lg font-bold text-gray-800 text-left">Drag & Drop Interaktif (Geser & Tarik)</h3>
                                </div>
                                <svg :class="expanded ? 'rotate-180' : ''" class="w-5 h-5 text-gray-500 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </button>
                            <div x-show="expanded" x-collapse class="p-5 border-t border-gray-200 bg-white leading-relaxed text-gray-600">
                                <p class="mb-3">Zenroute mendukung pengaturan waktu secara visual langsung di kanvas jadwal tanpa perlu mengetik angka jam.</p>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li><strong>Menggeser Jam (Move):</strong> Klik dan tahan (Hold) area tengah kartu aktivitas, lalu seret ke atas atau ke bawah untuk memindahkan jam mulai kegiatan.</li>
                                    <li><strong>Memperpanjang Durasi (Resize):</strong> Arahkan kursor ke garis paling bawah dari sebuah kartu aktivitas hingga kursor berubah bentuk (Tanda Panah Atas-Bawah). Klik dan tarik ke bawah untuk memperpanjang waktu kegiatan secara instan.</li>
                                </ul>
                            </div>
                        </div>

                        <div x-data="{ expanded: false }" class="border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow transition-shadow">
                            <button @click="expanded = !expanded" class="w-full flex items-center justify-between p-5 bg-gray-50 hover:bg-orange-50 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold">3</div>
                                    <h3 class="text-lg font-bold text-gray-800 text-left">Sistem Kustomisasi (Warna & Kategori)</h3>
                                </div>
                                <svg :class="expanded ? 'rotate-180' : ''" class="w-5 h-5 text-gray-500 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </button>
                            <div x-show="expanded" x-collapse class="p-5 border-t border-gray-200 bg-white leading-relaxed text-gray-600">
                                <p class="mb-3">Anda tidak dibatasi oleh kategori standar (Kerja/Belajar/dll). Anda bebas berkreasi!</p>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li>Buka menu <strong>Pengaturan</strong> di Sidebar.</li>
                                    <li>Gulir ke bawah ke bagian <strong>Kustomisasi Label & Warna</strong>.</li>
                                    <li>Pilih tipe yang ingin dibuat (Jenis Kegiatan / Prioritas).</li>
                                    <li>Ketik nama kegiatan (Contoh: "Olahraga" atau "Nongkrong").</li>
                                    <li>Pilih Tema Warna (Merah, Ungu, Hijau, dll).</li>
                                    <li>Klik Simpan. Kategori ini kini akan tersedia dan berwarna-warni saat Anda membuat jadwal!</li>
                                </ul>
                            </div>
                        </div>

                        <div x-data="{ expanded: false }" class="border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow transition-shadow">
                            <button @click="expanded = !expanded" class="w-full flex items-center justify-between p-5 bg-gray-50 hover:bg-purple-50 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center font-bold">4</div>
                                    <h3 class="text-lg font-bold text-gray-800 text-left">Route Tracking (Analitik Data)</h3>
                                </div>
                                <svg :class="expanded ? 'rotate-180' : ''" class="w-5 h-5 text-gray-500 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </button>
                            <div x-show="expanded" x-collapse class="p-5 border-t border-gray-200 bg-white leading-relaxed text-gray-600">
                                <ul class="list-disc pl-5 space-y-2">
                                    <li>Buka menu <strong>Route Tracking Overview</strong> untuk melihat kesehatan produktivitas Anda.</li>
                                    <li><strong>Ubah Rentang Waktu:</strong> Di sudut kanan atas dasbor, gunakan <i>dropdown</i> filter untuk melihat data Anda 1 Bulan Terakhir, 1 Tahun, hingga 5 Tahun terakhir.</li>
                                    <li>Sistem akan secara otomatis merangkum progres penyelesaian, jumlah total aktivitas, hingga distribusi warna berdasarkan rutinitas unik yang telah Anda lakukan.</li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>