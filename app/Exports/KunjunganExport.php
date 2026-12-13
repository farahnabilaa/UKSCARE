<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class KunjunganExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return Kunjungan::with(['siswa', 'obat'])
            ->get()
            ->map(function ($kunjungan) {
                return [
                    'nama_siswa' => $kunjungan->siswa->nama ?? '-',
                    'keluhan' => $kunjungan->keluhan ?? '-',
                    'nama_obat' => $kunjungan->obat->nama_obat ?? '-',
                    'tanggal_kunjungan' => $kunjungan->tanggal_kunjungan ?? '-',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Nama Siswa',
            'Keluhan',
            'Nama Obat',
            'Tanggal Kunjungan',
        ];
    }
}
