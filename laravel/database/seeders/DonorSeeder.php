<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DonorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('donors')->insert([
            [
                'name' => 'Andi Pratama',
                'email' => 'andi@example.com',
                'phone' => '081234567801',
                'is_anonymous' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@example.com',
                'phone' => '081234567802',
                'is_anonymous' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'phone' => '081234567803',
                'is_anonymous' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@example.com',
                'phone' => '081234567804',
                'is_anonymous' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Hamba Allah',
                'email' => 'anonim@example.com',
                'phone' => '081234567805',
                'is_anonymous' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}