<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CampaignSeeder::class,
            DonorSeeder::class,
            PaymentMethodSeeder::class,
            DonationSeeder::class,
            PartnerSeeder::class,
        ]);
    }
}