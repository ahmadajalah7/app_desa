<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_surat',
        'user_id',
        'jenis_id',
        'status_id',
        'keterangan'
    ];

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class, 'jenis_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    public function persyaratan()
    {
        return $this->hasMany(PersyaratanSurat::class, 'surat_id');
    }

}

