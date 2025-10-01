<!-- resources/views/landing.blade.php -->

<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>GameGeeksFams | Jual Beli Elektronik Gaming Bekas Padang</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-900 text-gray-100">
<div class="min-h-screen flex flex-col items-center justify-center">
<!-- Header Navigasi -->
<nav class="absolute top-0 right-0 p-6 text-right">
<a href="{{ route('login') }}" class="font-semibold text-gray-300 hover:text-white focus:outline-none focus:ring focus:ring-indigo-500 rounded-md p-2 transition duration-150">
Log in
</a>

        @if (Route::has('register'))
            <a href="{{ route('register') }}" class="ml-4 font-semibold bg-indigo-600 text-white py-2 px-4 rounded-lg hover:bg-indigo-700 transition duration-150 shadow-lg">
                Register
            </a>
        @endif
    </nav>

    <!-- Konten Utama -->
    <div class="text-center p-8 bg-gray-800 rounded-xl shadow-2xl max-w-lg mx-auto">
        <h1 class="text-5xl font-extrabold text-indigo-400 mb-4">
            GameGeeksFams
        </h1>
        <p class="text-xl text-gray-400 mb-6">
            Pusat Jual Beli Elektronik Gaming Bekas Terbaik di Kota Padang.
        </p>
        <p class="text-sm text-gray-500">
            Layanan ini khusus untuk transaksi lokal dan tatap muka (COD) di sekitar Padang.
        </p>
        <div class="mt-8">
            <a href="{{ route('register') }}" class="inline-block px-8 py-3 bg-green-500 text-white font-bold text-lg rounded-full shadow-lg hover:bg-green-600 transition duration-200 transform hover:scale-105">
                Mulai Jual Sekarang
            </a>
        </div>
    </div>
</div>

</body>
</html>