<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang bisa diisi.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status', // tambahin status: pending / active
    ];

    /**
     * Kolom yang disembunyikan.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast atribut.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relasi: 1 user bisa punya banyak surat.
     */
    public function surats()
    {
        return $this->hasMany(Surat::class);
    }

    /**
     * Relasi ke penduduk (1 user = 1 penduduk).
     */
    public function penduduk()
    {
        return $this->hasOne(Penduduk::class);
    }

    /**
     * Cek apakah user admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Cek apakah user penduduk.
     */
    public function isPenduduk(): bool
    {
        return $this->role === 'penduduk';
    }

    /**
     * Cek apakah akun sudah aktif (diverifikasi admin).
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
