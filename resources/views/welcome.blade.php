<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center p-6 text-center">
        <!-- Logo -->
        <div class="mb-8">
            <img src="{{ asset('images/logo_unsulbar.png') }}" alt="Logo" class="h-20 w-auto mx-auto shadow-lg rounded-xl">
        </div>

        <h1 class="text-4xl font-black text-gray-900 tracking-tight mb-2">BookingSystem</h1>
        <p class="text-gray-500 text-lg italic mb-8">"Reservasi ruangan jadi lebih mudah dan teratur."</p>
        
        <div class="flex flex-col sm:flex-row gap-4 mb-12">
            <a href="{{ route('login') }}" class="px-8 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-blue-200 shadow-lg hover:bg-blue-700 transition">
                Masuk ke Sistem
            </a>
            <a href="{{ route('register') }}" class="px-8 py-3 bg-white text-gray-700 font-bold rounded-xl border border-gray-200 hover:bg-gray-50 transition">
                Daftar Akun
            </a>
        </div>

        <div class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em]">
            Sistem Reservasi V1.0
        </div>
    </div>
</body>
</html>
