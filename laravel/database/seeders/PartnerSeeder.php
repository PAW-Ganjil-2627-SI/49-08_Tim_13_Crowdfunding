<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('partners')->insert([
            [
                'nama_lembaga' => 'Yayasan Peduli Sesama',
                'logo' => null,
                'alamat' => 'Bandung, Jawa Barat',
                'deskripsi' => 'Lembaga sosial yang membantu masyarakat membutuhkan.',
                'nama_pic' => 'Ahmad Fauzi',
                'telepon_pic' => '081234567811',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lembaga' => 'Rumah Zakat',
                'logo' => null,
                'alamat' => 'Bandung, Jawa Barat',
                'deskripsi' => 'Lembaga yang bergerak dalam bidang sosial dan kemanusiaan.',
                'nama_pic' => 'Rina Amelia',
                'telepon_pic' => '081234567812',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lembaga' => 'Komunitas Berbagi',
                'logo' => null,
                'alamat' => 'Jakarta, Indonesia',
                'deskripsi' => 'Komunitas yang menyalurkan bantuan kepada masyarakat.',
                'nama_pic' => 'Dedi Kurniawan',
                'telepon_pic' => '081234567813',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lembaga' => 'Yayasan Sehat Bersama',
                'logo' => null,
                'alamat' => 'Bekasi, Jawa Barat',
                'deskripsi' => 'Mitra penyalur bantuan kesehatan bagi masyarakat.',
                'nama_pic' => 'Maya Putri',
                'telepon_pic' => '081234567814',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_lembaga' => 'Lembaga Peduli Pendidikan',
                'logo' => null,
                'alamat' => 'Bogor, Jawa Barat',
                'deskripsi' => 'Lembaga yang mendukung pemerataan pendidikan.',
                'nama_pic' => 'Fajar Ramadhan',
                'telepon_pic' => '081234567815',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}