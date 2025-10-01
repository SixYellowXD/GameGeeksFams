<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/..._create_products_table.php

public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        // Relasi ke User (Penjual) dan Kategori
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Si Penjual
        $table->foreignId('category_id')->constrained()->onDelete('cascade');

        // Detail Produk
        $table->string('title');
        $table->text('description');
        $table->unsignedBigInteger('price');
        $table->string('image_path')->nullable(); // Lokasi gambar

        // Fitur Lokal: Lokasi dan Status
        $table->string('city')->default('Padang'); // Bisa dihardcode atau diisi
        $table->string('location_detail')->nullable(); // Misalnya: 'Kecamatan Padang Barat'
        $table->boolean('is_sold')->default(false);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
