<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswa')->insert([
            [
                'nama'     => 'Abdul Burhanudin',
                'npm'      => '230001',
                'prodi'    => 'Informatika',
                'fakultas' => 'Ilmu Komputer',
                'semester' => 5,
            ],
            [
                'nama'     => 'Siti Aminah',
                'npm'      => '210002',
                'prodi'    => 'Sistem Informasi',
                'fakultas' => 'Teknik',
                'semester' => 3,
            ],
            [
                'nama'     => 'Andi Wijaya',
                'npm'      => '210003',
                'prodi'    => 'Manajemen',
                'fakultas' => 'Ekonomi',
                'semester' => 7,
            ],
        ]);
    }
}
