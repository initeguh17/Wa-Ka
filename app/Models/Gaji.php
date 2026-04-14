<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Gaji extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'tanggal',
        'gaji_pokok',
        'bonus',
        'potongan',
        'keterangan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // accessor total gaji
    public function getTotalAttribute()
    {
        return ($this->gaji_pokok + $this->bonus) - $this->potongan;
    }
}
