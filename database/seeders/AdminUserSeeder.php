<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Cek dulu apakah user admin sudah ada
        if (!DB::table('users')->where('email', 'admin@desa.com')->exists()) {
            DB::table('users')->insert([
                'name' => 'Admin Desa',
                'email' => 'admin@desa.com',
                'password' => Hash::make('password123'), // password terenkripsi
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
