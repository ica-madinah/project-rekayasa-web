<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mahasiswas = [
            [
                'nim' => '251011700245',
                'nama' => 'Ica Madinah',
                'prodi' => 'Sistem Informasi',
                'kampus' => 'Universitas pamulang',
                'email' => 'icamadinah@gmail.com',
                'status' => 'aktif',
            ],
        ];

        foreach ($mahasiswas as $mahasiswa) {
            Mahasiswa::updateOrCreate(
                ['nim' => $mahasiswa['nim']],
                $mahasiswa
            );
        }
    }
}
