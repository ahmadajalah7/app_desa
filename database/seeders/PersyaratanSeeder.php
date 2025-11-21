<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisSurat;
use App\Models\Persyaratan;

class PersyaratanSeeder extends Seeder
{
    public function run(): void
    {
        // daftar persyaratan untuk setiap jenis surat
        $allPersyaratan = [
            'Surat Cerai' => [
                ['nama_field'=>'KTP Suami','tipe_input'=>'file','is_required'=>true],
                ['nama_field'=>'KTP Istri','tipe_input'=>'file','is_required'=>true],
                ['nama_field'=>'Kartu Keluarga','tipe_input'=>'file','is_required'=>true],
                ['nama_field'=>'Nomor Akta Nikah','tipe_input'=>'text','is_required'=>true],
                ['nama_field'=>'Alasan Perceraian','tipe_input'=>'textarea','is_required'=>true],
            ],
            'SKTM' => [
                ['nama_field'=>'KTP','tipe_input'=>'file','is_required'=>true],
                ['nama_field'=>'Kartu Keluarga','tipe_input'=>'file','is_required'=>true],
                ['nama_field'=>'Surat Permohonan','tipe_input'=>'file','is_required'=>true],
            ],
            'Domisili' => [
                ['nama_field'=>'KTP','tipe_input'=>'file','is_required'=>true],
                ['nama_field'=>'Kartu Keluarga','tipe_input'=>'file','is_required'=>true],
                ['nama_field'=>'Surat Permohonan','tipe_input'=>'file','is_required'=>true],
            ],
            'KTP' => [
                ['nama_field'=>'Foto Selfie','tipe_input'=>'file','is_required'=>true],
                ['nama_field'=>'Kartu Keluarga','tipe_input'=>'file','is_required'=>true],
                ['nama_field'=>'Surat Pengantar RT/RW','tipe_input'=>'file','is_required'=>true],
            ],
            'KK' => [
                ['nama_field'=>'KTP Kepala Keluarga','tipe_input'=>'file','is_required'=>true],
                ['nama_field'=>'Fotocopy KTP Anggota Keluarga','tipe_input'=>'file','is_required'=>true],
            ],
            'Surat Pengantar' => [
                ['nama_field'=>'KTP','tipe_input'=>'file','is_required'=>true],
                ['nama_field'=>'Keterangan','tipe_input'=>'textarea','is_required'=>true],
            ],
            'Surat Kehilangan' => [
                ['nama_field'=>'Surat Kehilangan Asli','tipe_input'=>'file','is_required'=>true],
                ['nama_field'=>'KTP','tipe_input'=>'file','is_required'=>true],
            ],
            'Surat Pindah' => [
                ['nama_field'=>'KTP','tipe_input'=>'file','is_required'=>true],
                ['nama_field'=>'Kartu Keluarga','tipe_input'=>'file','is_required'=>true],
                ['nama_field'=>'Surat Permohonan Pindah','tipe_input'=>'file','is_required'=>true],
            ],
        ];

        foreach ($allPersyaratan as $namaJenis => $fields) {
            $jenis = JenisSurat::where('nama_jenis', $namaJenis)->first();
            if ($jenis) {
                foreach ($fields as $f) {
                    Persyaratan::updateOrCreate(
                        ['jenis_id'=>$jenis->id, 'nama_field'=>$f['nama_field']],
                        $f + ['jenis_id'=>$jenis->id]
                    );
                }
            }
        }
    }
}
