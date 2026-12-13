<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Obat;
use App\Models\Kunjungan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalObat = Obat::count();
        $totalKunjungan = Kunjungan::count();

        $kunjunganHariIni = Kunjungan::whereDate(
            'tanggal_kunjungan',
            today()
        )->count();

        $kunjunganTerbaru = Kunjungan::with(['siswa', 'obat'])
            ->latest()
            ->take(5)
            ->get();

        $stokMenipis = Obat::where('stok', '<=', 10)->get();

        return view('dashboard.index', compact(
            'totalSiswa',
            'totalObat',
            'totalKunjungan',
            'kunjunganHariIni',
            'kunjunganTerbaru',
            'stokMenipis'
        ));
    }
}