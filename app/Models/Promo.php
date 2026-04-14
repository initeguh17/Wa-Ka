<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'judul',
        'deskripsi',
        'harga_promo',
        'tanggal_mulai',
        'tanggal_selesai',
        'hari_aktif',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Promo aktif otomatis (hari/tanggal)
    public function getIsActiveAttribute()
    {
        $today = Carbon::now()->locale('id')->isoFormat('dddd');
        $todayDate = Carbon::today();

        $isWithinDate = (!$this->tanggal_mulai || $this->tanggal_mulai <= $todayDate)
            && (!$this->tanggal_selesai || $this->tanggal_selesai >= $todayDate);

        $isDayMatch = !$this->hari_aktif || $this->hari_aktif == $today;

        return $this->status === 'aktif' && ($isWithinDate && $isDayMatch);
    }
}
