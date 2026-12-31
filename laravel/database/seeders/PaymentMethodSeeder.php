<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('payment_methods')->insert([
            [
                'bank_name' => 'Bank BCA',
                'type' => 'bank',
                'account_number' => '1234567890',
                'owner_name' => 'MR BUAS Crowdfunding',
                'logo' => null,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bank_name' => 'Bank Mandiri',
                'type' => 'bank',
                'account_number' => '9876543210',
                'owner_name' => 'MR BUAS Crowdfunding',
                'logo' => null,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bank_name' => 'Bank BRI',
                'type' => 'bank',
                'account_number' => '1122334455',
                'owner_name' => 'MR BUAS Crowdfunding',
                'logo' => null,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bank_name' => 'GoPay',
                'type' => 'ewallet',
                'account_number' => '081234567800',
                'owner_name' => 'MR BUAS Crowdfunding',
                'logo' => null,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'bank_name' => 'DANA',
                'type' => 'ewallet',
                'account_number' => '081234567899',
                'owner_name' => 'MR BUAS Crowdfunding',
                'logo' => null,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}