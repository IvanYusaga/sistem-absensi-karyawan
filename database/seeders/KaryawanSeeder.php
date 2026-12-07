<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Karyawan;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        $karyawan = [
            // 5 Karyawan Sidoarjo
            [
                'nama_lengkap' => 'Andi Pratama',
                'lokasi_penempatan' => 'Sidoarjo',
            ],
            [
                'nama_lengkap' => 'Budi Santoso',
                'lokasi_penempatan' => 'Sidoarjo',
            ],
            [
                'nama_lengkap' => 'Citra Lestari',
                'lokasi_penempatan' => 'Sidoarjo',
            ],
            [
                'nama_lengkap' => 'Dedi Kurniawan',
                'lokasi_penempatan' => 'Sidoarjo',
            ],
            [
                'nama_lengkap' => 'Eka Putri',
                'lokasi_penempatan' => 'Sidoarjo',
            ],

            // 5 Karyawan Surabaya
            [
                'nama_lengkap' => 'Fajar Ramadhan',
                'lokasi_penempatan' => 'Surabaya',
            ],
            [
                'nama_lengkap' => 'Gita Anggraini',
                'lokasi_penempatan' => 'Surabaya',
            ],
            [
                'nama_lengkap' => 'Hendra Wijaya',
                'lokasi_penempatan' => 'Surabaya',
            ],
            [
                'nama_lengkap' => 'Indah Permata',
                'lokasi_penempatan' => 'Surabaya',
            ],
            [
                'nama_lengkap' => 'Joko Susilo',
                'lokasi_penempatan' => 'Surabaya',
            ],
        ];

        foreach ($karyawan as $data) {
            Karyawan::create($data);
        }
    }
}
