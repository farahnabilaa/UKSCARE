<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Obat;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        Obat::create([
            'nama_obat' => 'Paracetamol',
            'jenis' => 'Tablet',
            'stok' => 50,
            'satuan' => 'Tablet',
            'deskripsi' => 'Obat yang tersedia di UKS'
        ]);

        Obat::create([
            'nama_obat' => 'Betadine',
            'jenis' => 'Antiseptik',
            'stok' => 20,
            'satuan' => 'Botol',
            'deskripsi' => 'Antiseptik'
        ]);

        Obat::create([
            'nama_obat' => 'Plester',
            'jenis' => 'P3K',
            'stok' => 30,
            'satuan' => 'Pack',
            'deskripsi' => 'Perlengkapan P3K'
        ]);

        Obat::create([
            'nama_obat' => 'Minyak Kayu Putih',
            'jenis' => 'Cair',
            'stok' => 15,
            'satuan' => 'Botol',
            'deskripsi' => 'Minyak kayu putih'
        ]);
    }
}