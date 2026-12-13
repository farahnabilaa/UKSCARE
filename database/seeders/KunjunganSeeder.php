<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kunjungan;
use App\Models\Siswa;
use App\Models\Obat;

class KunjunganSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = Siswa::all();
        $obat = Obat::all();

        if ($siswa->isEmpty() || $obat->isEmpty()) {
            return;
        }

        $dataKunjungan = [
            [
                'keluhan' => 'Sakit kepala dan pusing',
                'jumlah_obat' => 1,
                'tanggal_kunjungan' => now()->toDateString(),
                'keterangan' => 'Siswa beristirahat sebentar sebelum kembali ke kelas.',
            ],
            [
                'keluhan' => 'Sakit perut',
                'jumlah_obat' => 1,
                'tanggal_kunjungan' => now()->toDateString(),
                'keterangan' => 'Siswa mengeluh sakit perut saat jam pelajaran.',
            ],
            [
                'keluhan' => 'Demam',
                'jumlah_obat' => 1,
                'tanggal_kunjungan' => now()->toDateString(),
                'keterangan' => 'Suhu tubuh diperiksa oleh petugas UKS.',
            ],
            [
                'keluhan' => 'Mual',
                'jumlah_obat' => 1,
                'tanggal_kunjungan' => now()->subDay()->toDateString(),
                'keterangan' => 'Siswa beristirahat di ruang UKS.',
            ],
            [
                'keluhan' => 'Pusing setelah olahraga',
                'jumlah_obat' => 1,
                'tanggal_kunjungan' => now()->subDay()->toDateString(),
                'keterangan' => 'Siswa beristirahat setelah kegiatan olahraga.',
            ],
            [
                'keluhan' => 'Batuk',
                'jumlah_obat' => 1,
                'tanggal_kunjungan' => now()->subDays(2)->toDateString(),
                'keterangan' => 'Siswa mengeluh batuk saat berada di kelas.',
            ],
            [
                'keluhan' => 'Sakit kepala',
                'jumlah_obat' => 1,
                'tanggal_kunjungan' => now()->subDays(2)->toDateString(),
                'keterangan' => 'Siswa beristirahat dan minum air putih.',
            ],
            [
                'keluhan' => 'Kurang enak badan',
                'jumlah_obat' => 1,
                'tanggal_kunjungan' => now()->subDays(3)->toDateString(),
                'keterangan' => 'Siswa beristirahat sebelum melanjutkan aktivitas.',
            ],
        ];

        foreach ($dataKunjungan as $data) {
            Kunjungan::create([
                'siswa_id' => $siswa->random()->id,
                'obat_id' => $obat->random()->id,
                'keluhan' => $data['keluhan'],
                'jumlah_obat' => $data['jumlah_obat'],
                'tanggal_kunjungan' => $data['tanggal_kunjungan'],
                'keterangan' => $data['keterangan'],
            ]);
        }
    }
}