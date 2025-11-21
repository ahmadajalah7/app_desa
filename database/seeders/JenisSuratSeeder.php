<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisSurat;

class JenisSuratSeeder extends Seeder
{
    public function run(): void
    {
        $jenisSurat = [
            'SKTM',
            'Domisili',
            'KTP',
            'KK',
            'Surat Cerai',
            'Surat Pengantar',
            'Surat Kehilangan',
            'Surat Pindah',
        ];

        foreach ($jenisSurat as $jenis) {
            JenisSurat::updateOrCreate(
                ['nama_jenis' => $jenis],
                ['nama_jenis' => $jenis]
            );
        }
    }
}
