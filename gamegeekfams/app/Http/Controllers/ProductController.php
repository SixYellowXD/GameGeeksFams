<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk (Untuk halaman pembeli - akan kita kerjakan nanti)
     */
    public function index()
    {
        // Untuk sementara, kita tampilkan hanya produk yang dijual user saat ini
        $products = Auth::user()->products()->latest()->get();
        return view('products.index', compact('products'));
    }

    /**
     * Menampilkan form untuk membuat produk baru (Jual Barang)
     */
    public function create()
    {
        // Ambil semua kategori untuk dropdown
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * Menyimpan produk yang baru dibuat ke database
     */
    public function store(Request $request)
    {
        // 1. Validasi Data Input
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|integer|min:10000',
            'location_detail' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Maks 2MB
        ]);

        $imagePath = null;
        
        // 2. Upload Gambar ke Storage
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('public/products');
            // Ganti 'public/' dengan 'storage/' agar siap diakses publik
            $imagePath = str_replace('public/', 'storage/', $imagePath);
        }

        // 3. Simpan Data ke Database
        Product::create([
            'user_id' => Auth::id(), // ID penjual adalah user yang sedang login
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'image_path' => $imagePath,
            'city' => 'Padang', // Dihardcode sesuai permintaan
            'location_detail' => $request->location_detail,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Iklan barang berhasil dipasang!');
    }

    // Metode show, edit, update, destroy lainnya akan diisi selanjutnya...
    public function show(Product $product) {}
    public function edit(Product $product) {}
    public function update(Request $request, Product $product) {}
    public function destroy(Product $product) {}
}
