<x-app-layout>
<x-slot name="header">
<h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
Pasang Iklan Baru (Jual Barang)
</h2>
</x-slot>

<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-xl sm:rounded-lg p-6 lg:p-8">
            
            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Judul Barang -->
                <div class="mb-6">
                    <label for="title" class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-1">Judul Iklan (Contoh: PS5 Slim + 2 Controller)</label>
                    <input id="title" class="block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white" type="text" name="title" value="{{ old('title') }}" required autofocus />
                    @error('title')
                        <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori Barang -->
                <div class="mb-6">
                    <label for="category_id" class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
                    <select id="category_id" name="category_id" class="block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deskripsi Barang -->
                <div class="mb-6">
                    <label for="description" class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-1">Deskripsi & Kondisi Barang</label>
                    <textarea id="description" name="description" rows="4" class="block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Harga -->
                <div class="mb-6">
                    <label for="price" class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-1">Harga (Rp)</label>
                    <input id="price" class="block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white" type="number" name="price" value="{{ old('price') }}" required min="10000" />
                    @error('price')
                        <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Foto Barang -->
                <div class="mb-6">
                    <label for="image" class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-1">Foto Barang</label>
                    <input id="image" class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-900 dark:file:text-indigo-300" type="file" name="image" required />
                    @error('image')
                        <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Lokasi Detail Penjual (hanya Padang) -->
                <div class="mb-6">
                    <label for="location_detail" class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-1">Lokasi Detail (Kecamatan atau Area COD di Padang)</label>
                    <input id="location_detail" class="block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white" type="text" name="location_detail" value="{{ old('location_detail') }}" placeholder="Contoh: Lubuk Begalung, dekat Basko Mall" required />
                    @error('location_detail')
                        <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Sistem default kota Anda adalah Padang.</p>
                </div>


                <div class="flex items-center justify-end mt-4">
                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition duration-150">
                        Pasang Iklan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</x-app-layout>