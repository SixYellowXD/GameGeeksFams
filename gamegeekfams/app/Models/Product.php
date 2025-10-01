<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'price',
        'image_path',
        'city',
        'location_detail',
        'is_sold',
    ];

    /**
     * Relasi: Setiap Produk dimiliki oleh 1 Penjual (User)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Setiap Produk memiliki 1 Kategori
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
