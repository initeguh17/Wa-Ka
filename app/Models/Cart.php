<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'product_type', // admin atau supplier
        'quantity',
    ];

    // Relasi dinamis
    public function productAdmin()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function productSupplier()
    {
        return $this->belongsTo(SupplierProduct::class, 'product_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
