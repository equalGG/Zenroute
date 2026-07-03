<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Verifikasi Email</title>
</head>
<body class="bg-gray-50 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-lg max-w-md w-full border border-gray-100 text-center">
        <h2 class="text-2xl font-bold text-indigo-600 mb-2">Verifikasi Email Anda</h2>
        <p class="text-gray-500 text-sm mb-6">
            Kami sudah kirim link verifikasi ke email Anda. Klik link tersebut sebelum bisa mengakses Zenroute.
        </p>

        @if (session('status'))
            <p class="text-green-600 text-sm mb-4">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
            @csrf
            <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-2 rounded-lg hover:bg-indigo-700 transition">
                Kirim Ulang Link Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-gray-500 text-sm hover:underline">Keluar</button>
        </form>
    </div>
</body>
</html>