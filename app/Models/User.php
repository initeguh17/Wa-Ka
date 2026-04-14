<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'alamat',
        'telp',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Produk yang dimiliki supplier
    public function supplierProducts()
    {
        return $this->hasMany(SupplierProduct::class, 'user_id');
    }

    public function supplier()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    // Produk yang disetujui super admin
    public function approvedProducts()
    {
        return $this->hasMany(SupplierProduct::class, 'approved_by');
    }

    public function ulasanProduk()
{
    return $this->hasMany(\App\Models\UlasanProduk::class, 'user_id');
}

public function ulasanDelivery()
{
    return $this->hasMany(\App\Models\UlasanDelivery::class, 'user_id');
}

}
