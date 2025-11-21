<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Status extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_status',
    ];

    // Relasi ke Surat
    public function surats()
    {
        return $this->hasMany(Surat::class, 'status_id');
    }
}
