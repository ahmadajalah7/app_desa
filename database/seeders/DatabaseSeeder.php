<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Panggil seeder admin
        $this->call([
            AdminUserSeeder::class,
            PendudukUserSeeder::class,
            JenisSuratSeeder::class,
            StatusSeeder::class,
            PersyaratanSeeder::class,
        ]);
    }
}

