<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController; // Tambahkan ini
use Illuminate\Support\Facades\Route;

// --- RUTE PUBLIK (HOME/LANDING PAGE) ---
// Jika user sudah login, arahkan ke dashboard. Jika belum, arahkan ke halaman Login.
// Kita bisa menggunakan 'dashboard' sebagai halaman utama setelah login.
Route::get('/', function () {
    // Memeriksa apakah pengguna sudah terautentikasi
    if (auth()->check()) {
        // Jika sudah login, arahkan ke Dashboard (atau ganti dengan home.blade.php buatan Anda)
        return redirect()->route('dashboard');
    }
    // Jika belum login, tampilkan halaman landing (kita akan buat view sederhana)
    return view('landing'); // <-- Mengubah 'welcome' menjadi 'landing'
})->name('home');


// --- RUTE TERLINDUNGI (MEMBUTUHKAN LOGIN) ---
Route::middleware(['auth', 'verified'])->group(function () {
    // 1. DASHBOARD
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // 2. MANAJEMEN PRODUK (Fitur Jual Barang Anda)
    // Rute CRUD untuk penjual
    Route::resource('products', ProductController::class);

    // 3. PROFIL PENGGUNA
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rute untuk user yang sudah login (Penjual)
Route::middleware(['auth'])->group(function () {
    // CRUD Barang (Hanya bisa diakses setelah login)
    Route::resource('products', ProductController::class);
    // ... rute profil, dll.
});

require __DIR__.'/auth.php';
