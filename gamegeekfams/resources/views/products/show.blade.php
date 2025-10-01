<x-app-layout>
<x-slot name="header">
<h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
Detail Barang: {{ $product->title }}
</h2>
</x-slot>

<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-xl sm:rounded-lg p-6 lg:p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Kolom Kiri: Gambar & Harga -->
            <div>
                <img src="{{ asset('storage/' . str_replace('storage/', '', $product->image_path)) }}" 
                     alt="{{ $product->title }}" 
                     class="w-full h-auto object-cover rounded-xl shadow-lg mb-6 border border-gray-200 dark:border-gray-700">
                
                <div class="text-center bg-indigo-100 dark:bg-indigo-900/50 p-4 rounded-lg">
                    <p class="text-3xl font-extrabold text-green-700 dark:text-green-400">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                </div>
                <!-- Tombol Chat Penjual -->
                @if (Auth::check() && Auth::id() !== $product->user_id)
                    <div class="mt-6">
                        <a href="{{ route('chats.show', ['product' => $product->id, 'receiver' => $product->user_id]) }}" 
                        class="w-full block text-center py-3 bg-red-600 hover:bg-red-700 text-white font-bold text-lg rounded-full shadow-lg transition duration-150">
                            Mulai Chat dengan Penjual
                        </a>
                    </div>
                @elseif (Auth::id() === $product->user_id)
                    <div class="mt-6 text-center text-sm text-gray-500 dark:text-gray-400">
                        Ini adalah iklan Anda. Lihat <a href="{{ route('products.index') }}" class="text-indigo-500 hover:underline">Barang Dagangan Saya</a>.
                    </div>
                @else
                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Tertarik dengan barang ini?</p>
                        <a href="{{ route('login') }}" class="w-full block text-center py-3 bg-red-600 hover:bg-red-700 text-white font-bold text-lg rounded-full shadow-lg transition duration-150">
                            Login untuk Mulai Chat
                        </a>
                    </div>
                @endif
                
            </div>
            
            <!-- Kolom Kanan: Deskripsi & Info Penjual -->
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-50 mb-4">{{ $product->title }}</h1>

                <div class="mb-6 border-b pb-4 border-gray-200 dark:border-gray-700">
                    <p class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">Deskripsi Produk:</p>
                    <p class="text-gray-600 dark:text-gray-400 whitespace-pre-line">{{ $product->description }}</p>
                </div>

                <div class="space-y-3 mb-6">
                    <p class="text-gray-700 dark:text-gray-300">
                        <span class="font-semibold">Kategori:</span> {{ $product->category->name }}
                    </p>
                    <p class="text-gray-700 dark:text-gray-300">
                        <span class="font-semibold">Status:</span> 
                        <span class="{{ $product->is_sold ? 'text-red-500' : 'text-green-500' }}">
                            {{ $product->is_sold ? 'TERJUAL' : 'TERSEDIA' }}
                        </span>
                    </p>
                    <p class="text-gray-700 dark:text-gray-300">
                        <span class="font-semibold">Diposting:</span> {{ $product->created_at->diffForHumans() }}
                    </p>
                </div>

                <!-- Info Penjual -->
                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg shadow-inner">
                    <h4 class="font-bold text-lg text-indigo-600 dark:text-indigo-400 mb-2">Informasi Penjual</h4>
                    <p class="text-gray-700 dark:text-gray-300">
                        <span class="font-semibold">Nama Akun:</span> {{ $product->user->name }}
                    </p>
                    <p class="text-gray-700 dark:text-gray-300 flex items-center">
                        <span class="font-semibold mr-1">Lokasi COD:</span>
                        <span class="text-lg font-bold text-red-500 mr-2">📍</span>
                        {{ $product->location_detail }} (Padang)
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

</x-app-layout>