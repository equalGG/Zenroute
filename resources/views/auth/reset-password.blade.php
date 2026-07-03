<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Reset Password</title>
</head>
<body class="bg-gray-50 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-lg max-w-md w-full border border-gray-100">
        <h2 class="text-2xl font-bold text-center text-indigo-600 mb-6">Password Baru</h2>
        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="email" name="email" value="{{ $email }}" required class="block w-full rounded-md border-gray-300 px-3 py-2 sm:text-sm ring-1 ring-gray-300">
            <input type="password" name="password" placeholder="Password baru" required class="block w-full rounded-md border-gray-300 px-3 py-2 sm:text-sm ring-1 ring-gray-300">
            <input type="password" name="password_confirmation" placeholder="Konfirmasi password" required class="block w-full rounded-md border-gray-300 px-3 py-2 sm:text-sm ring-1 ring-gray-300">
            @error('password') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700">Reset Password</button>
        </form>
    </div>
</body>
</html>