<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'deskripsi',
        'harga_awal',
        'harga_jual',
        'stok',
        'kategori',
        'gambar',
        'status',
        'catatan_admin',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'harga_awal' => 'decimal:2',
        'harga_jual' => 'decimal:2',
    ];

    // 🧑‍💼 Relasi ke supplier (pemilik produk)
    public function supplier()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // 👑 Relasi ke super admin yang menyetujui
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // 🧮 Scope untuk memfilter berdasarkan status
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // 📦 Scope untuk produk aktif (disetujui)
    public function scopeAktif($query)
    {
        return $query->where('status', 'disetujui');
    }

    // 📅 Accessor untuk format tanggal approval
    public function getApprovedDateAttribute()
    {
        return $this->approved_at
            ? $this->approved_at->format('d M Y H:i')
            : '-';
    }

    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

}
