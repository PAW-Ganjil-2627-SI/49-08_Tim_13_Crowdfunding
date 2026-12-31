<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DonationSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('donations')->insert([
            [
                'campaign_id' => 1,
                'campaign_name' => 'Bantuan Pendidikan Anak Yatim',
                'amount' => 100000,
                'payment_method_id' => 1,
                'donor_name' => 'Andi Pratama',
                'status' => 'pending',
                'created_at' => now(),
            ],
            [
                'campaign_id' => 2,
                'campaign_name' => 'Bantuan Korban Bencana Alam',
                'amount' => 200000,
                'payment_method_id' => 2,
                'donor_name' => 'Siti Aminah',
                'status' => 'pending',
                'created_at' => now(),
            ],
            [
                'campaign_id' => 3,
                'campaign_name' => 'Program Berbagi Makanan',
                'amount' => 150000,
                'payment_method_id' => 3,
                'donor_name' => 'Budi Santoso',
                'status' => 'pending',
                'created_at' => now(),
            ],
            [
                'campaign_id' => 4,
                'campaign_name' => 'Bantuan Pengobatan',
                'amount' => 250000,
                'payment_method_id' => 4,
                'donor_name' => 'Dewi Lestari',
                'status' => 'pending',
                'created_at' => now(),
            ],
            [
                'campaign_id' => 5,
                'campaign_name' => 'Renovasi Rumah Ibadah',
                'amount' => 300000,
                'payment_method_id' => 5,
                'donor_name' => 'Hamba Allah',
                'status' => 'pending',
                'created_at' => now(),
            ],
        ]);
    }
}