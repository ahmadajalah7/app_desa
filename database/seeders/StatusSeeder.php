<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Status; // <-- jangan lupa import model

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            'Menunggu',
            'Diproses',
            'Selesai',
        ];

        foreach ($statuses as $status) {
            Status::updateOrCreate(
                ['nama_status' => $status],
                ['nama_status' => $status]
            );
        }
    }
}
