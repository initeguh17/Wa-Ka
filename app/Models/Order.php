<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total',
        'status',
        'metode_bayar',
        'bukti_bayar',
        'alamat',
    ];

    public $timestamps = true;

    // Relasi ke user (customer)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke item
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function deliveryUser()
    {
        return $this->belongsTo(User::class, 'user_id')->where('role', 'delivery');
    }

    public function productReviews()
{
    return $this->hasMany(\App\Models\UlasanProduk::class, 'order_id');
}

public function deliveryReview()
{
    return $this->hasOne(\App\Models\UlasanDelivery::class, 'order_id');
}

}
