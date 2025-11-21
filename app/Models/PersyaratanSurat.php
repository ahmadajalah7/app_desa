<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersyaratanSurat extends Model
{
    protected $fillable = [
        'surat_id',
        'field',
        'value',
    ];

    // 🔗 Relasi ke Surat
    public function surat()
    {
        return $this->belongsTo(Surat::class);
    }
}
