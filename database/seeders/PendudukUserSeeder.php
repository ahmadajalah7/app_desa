<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PendudukUserSeeder extends Seeder
{
    public function run(): void
    {
        // Cek dulu apakah user penduduk sudah ada
        if (!DB::table('users')->where('email', 'warga@desa.com')->exists()) {
            DB::table('users')->insert([
                'name' => 'Warga Desa',
                'email' => 'warga@desa.com',
                'password' => Hash::make('password123'), // password terenkripsi
                'role' => 'penduduk', // role penduduk
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
