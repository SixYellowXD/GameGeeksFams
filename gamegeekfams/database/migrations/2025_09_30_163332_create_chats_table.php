<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/..._create_chats_table.php

public function up(): void
{
    Schema::create('chats', function (Blueprint $table) {
        $table->id();
        // Identifikasi 2 user yang terlibat (Penjual & Pembeli)
        $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('receiver_id')->constrained('users')->onDelete('cascade');
        // Identifikasi barang yang sedang dibicarakan (Opsional, tapi bagus)
        $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
        
        $table->text('message');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};
