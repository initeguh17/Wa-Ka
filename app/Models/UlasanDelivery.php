<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UlasanDelivery extends Model
{
    use HasFactory;

    protected $table = 'ulasan_deliveries';
    protected $fillable = [
        'user_id', 'order_id', 'delivery_id', 'rating', 'komentar'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function delivery()
    {
        return $this->belongsTo(User::class, 'delivery_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function stars()
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }
}
