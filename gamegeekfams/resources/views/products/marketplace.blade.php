<x-app-layout>
<x-slot name="header">
<div class="flex justify-between items-center">
<h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
Barang Dagangan Saya
</h2>
<a href="{{ route('products.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-150">
+ Pasang Iklan Baru
</a>
</div>
</x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Pesan Status (Success) -->
        @if (session('success'))
            <div class="bg-green-500 text-white p-4 rounded-lg mb-6 shadow-md">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            @if ($products->isEmpty())
                <div class="p-6 text-gray-900 dark:text-gray-100 text-center">
                    <p class="text-xl font-semibold mb-4">Anda belum memposting barang apapun.</p>
                    <a href="{{ route('products.create') }}" class="text-indigo-500 hover:text-indigo-400">
                        Ayo, jual barang gaming bekas Anda sekarang!
                    </a>
                </div>
            @else
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($products as $product)
                            <div class="bg-gray-100 dark:bg-gray-700 rounded-xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden">
                                
                                <!-- Status Terjual/Tersedia -->
                                <div class="p-2 text-center text-sm font-bold {{ $product->is_sold ? 'bg-red-500 text-white' : 'bg-green-500 text-white' }}">
                                    {{ $product->is_sold ? 'TERJUAL' : 'TERSEDIA' }}
                                </div>

                                <div class="h-48 overflow-hidden">
                                    <!-- Tampilkan gambar, pastikan path storage/products/image.jpg sudah benar -->
                                    <img src="{{ asset('storage/' . str_replace('storage/', '', $product->image_path)) }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
                                </div>
                                
                                <div class="p-4">
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-50 mb-1 line-clamp-2">{{ $product->title }}</h3>
                                    <p class="text-indigo-500 font-extrabold text-lg mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Kategori: {{ $product->category->name }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Lokasi: {{ $product->location_detail }}</p>
                                    
                                    <!-- Aksi -->
                                    <div class="mt-4 flex space-x-3">
                                        <!-- Tautan Edit -->
                                        <a href="{{ route('products.edit', $product) }}" class="flex-1 text-center py-2 px-3 bg-yellow-500 hover:bg-yellow-600 text-white rounded-md font-semibold text-sm transition duration-150">
                                            Edit
                                        </a>

                                        <!-- Form Hapus -->
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus iklan ini? Tindakan ini tidak dapat dibatalkan.');" class="flex-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full py-2 px-3 bg-red-600 hover:bg-red-700 text-white rounded-md font-semibold text-sm transition duration-150">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

</x-app-layout>