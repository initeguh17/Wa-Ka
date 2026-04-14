<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorit extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'product_type',
    ];

    // Relasi ke produk admin
    public function productAdmin()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // Relasi ke produk supplier
    public function productSupplier()
    {
        return $this->belongsTo(SupplierProduct::class, 'product_id');
    }
}
