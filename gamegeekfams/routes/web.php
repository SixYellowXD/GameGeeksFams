<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik (Marketplace & Landing Page)
|--------------------------------------------------------------------------
*/

// Rute utama ('/') akan menampilkan katalog produk untuk pembeli (Marketplace).
Route::get('/', [ProductController::class, 'marketplace'])->name('marketplace');

// Rute Detail Produk (Bisa diakses publik, tapi tombol chat hanya muncul jika login)
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

/*
|--------------------------------------------------------------------------
| Rute Terlindungi (Membutuhkan Login)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // 1. DASHBOARD PENGGUNA (Halaman Default setelah Login)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // 2. MANAJEMEN BARANG DAGANGAN (CRUD oleh Penjual)
    
    // products.index => Digunakan untuk menampilkan barang yang dijual user yang bersangkutan
    Route::get('/my-products', [ProductController::class, 'index'])->name('products.index');

    // CRUD Resource (Hanya tersisa create, store, edit, update, destroy)
    Route::resource('products', ProductController::class)->except(['index', 'show']);

    // 3. SISTEM CHAT
    Route::get('/chats', [ChatController::class, 'index'])->name('chats.index');
    Route::get('/chats/{product}/{receiver}', [ChatController::class, 'show'])->name('chats.show');
    Route::post('/chats/{product}/{receiver}', [ChatController::class, 'sendMessage'])->name('chats.send');

    // 4. PROFIL PENGGUNA
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Rute Autentikasi Laravel Breeze
require __DIR__.'/auth.php';
