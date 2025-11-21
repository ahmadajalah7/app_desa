<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JenisSurat extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_jenis',
        'deskripsi',
    ];

    // Relasi ke Surat
    public function surats()
    {
        return $this->hasMany(Surat::class, 'jenis_id');
    }

    public function persyaratan()
    {
        return $this->hasMany(PersyaratanSurat::class, 'jenis_id');
    }


}
