<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'slug',
        'deskripsi',
        'harga',
        'stok',
        'kategori',
        'gambar',
        'status',
    ];

    // Buat slug otomatis dari nama produk
    protected static function booted()
    {
        static::creating(function ($product) {
            $product->slug = Str::slug($product->nama);
        });
    }

    // Relasi ke User (pemilik produk: admin atau supplier)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Contoh relasi ke promo (kalau nanti ditambahkan tabel promos)
    public function promo()
    {
        return $this->hasOne(Promo::class);
    }
}
