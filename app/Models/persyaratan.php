<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persyaratan extends Model
{
    protected $fillable = [
        'jenis_id',
        'nama_field',
        'tipe_input',
        'is_required'
    ];

    public function jenisSurat() {
        return $this->belongsTo(JenisSurat::class, 'jenis_id');
    }
}
