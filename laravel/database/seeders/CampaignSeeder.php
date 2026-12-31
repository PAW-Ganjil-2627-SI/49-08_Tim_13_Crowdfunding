<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CampaignSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('campaigns')->insert([
            [
                'title' => 'Bantuan Pendidikan Anak Yatim',
                'category' => 'Pendidikan',
                'target_amount' => 10000000,
                'current_amount' => 0,
                'description' => 'Penggalangan dana untuk membantu biaya pendidikan anak yatim.',
                'image' => null,
                'created_at' => now(),
            ],
            [
                'title' => 'Bantuan Korban Bencana Alam',
                'category' => 'Kemanusiaan',
                'target_amount' => 20000000,
                'current_amount' => 0,
                'description' => 'Bantuan kebutuhan pokok bagi korban bencana alam.',
                'image' => null,
                'created_at' => now(),
            ],
            [
                'title' => 'Program Berbagi Makanan',
                'category' => 'Sosial',
                'target_amount' => 5000000,
                'current_amount' => 0,
                'description' => 'Menyediakan makanan bagi masyarakat yang membutuhkan.',
                'image' => null,
                'created_at' => now(),
            ],
            [
                'title' => 'Bantuan Pengobatan',
                'category' => 'Kesehatan',
                'target_amount' => 15000000,
                'current_amount' => 0,
                'description' => 'Membantu biaya pengobatan masyarakat kurang mampu.',
                'image' => null,
                'created_at' => now(),
            ],
            [
                'title' => 'Renovasi Rumah Ibadah',
                'category' => 'Keagamaan',
                'target_amount' => 12000000,
                'current_amount' => 0,
                'description' => 'Penggalangan dana untuk renovasi rumah ibadah.',
                'image' => null,
                'created_at' => now(),
            ],
        ]);
    }
}