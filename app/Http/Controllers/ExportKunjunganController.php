<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class KunjunganExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Kunjungan::with(['siswa', 'obat'])
            ->get()
            ->map(function ($kunjungan) {
                return [
                    'Nama Siswa' => $kunjungan->siswa->nama ?? '-',
                    'Keluhan' => $kunjungan->keluhan,
                    'Nama Obat' => $kunjungan->obat->nama_obat ?? '-',
                    'Jumlah Obat' => $kunjungan->jumlah_obat,
                    'Tanggal Kunjungan' => $kunjungan->tanggal_kunjungan,
                    'Keterangan' => $kunjungan->keterangan,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Nama Siswa',
            'Keluhan',
            'Nama Obat',
            'Jumlah Obat',
            'Tanggal Kunjungan',
            'Keterangan',
        ];
    }
}