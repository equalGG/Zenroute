<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Lupa Password</title>
</head>
<body class="bg-gray-50 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-lg max-w-md w-full border border-gray-100">
        <h2 class="text-2xl font-bold text-center text-indigo-600 mb-6">Lupa Password</h2>
        @if (session('status')) <p class="text-green-600 text-sm text-center mb-4">{{ session('status') }}</p> @endif
        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf
            <input type="email" name="email" placeholder="Email Anda" required class="block w-full rounded-md border-gray-300 px-3 py-2 sm:text-sm ring-1 ring-gray-300">
            @error('email') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700">Kirim Link Reset</button>
        </form>
    </div>
</body>
</html>