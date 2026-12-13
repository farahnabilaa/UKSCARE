<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        Siswa::create([
            'nama' => 'Andi Saputra',
            'kelas' => 'XI PPLG 1',
            'jenis_kelamin' => 'Laki-laki',
        ]);

        Siswa::create([
            'nama' => 'Siti Aisyah',
            'kelas' => 'XI PPLG 2',
            'jenis_kelamin' => 'Perempuan',
        ]);

        Siswa::create([
            'nama' => 'Budi Santoso',
            'kelas' => 'X PPLG 1',
            'jenis_kelamin' => 'Laki-laki',
        ]);
    }
}