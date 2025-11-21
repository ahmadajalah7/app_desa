<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penduduk extends Model
{
    use HasFactory;

protected $fillable = [
    'nik',
    'nama',
    'alamat',
    'tanggal_lahir',
    'jenis_kelamin',
    'agama','pekerjaan',
    'user_id',
    'status'
];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
