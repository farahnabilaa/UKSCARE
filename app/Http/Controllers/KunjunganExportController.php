<?php
namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\KunjunganExport;

class KunjunganExportController extends Controller
{
    public function pdf()
    {
        $kunjungans = Kunjungan::with(['siswa', 'obat'])
            ->latest()
            ->get();

        $pdf = Pdf::loadView(
            'kunjungan.pdf',
            compact('kunjungans')
        );

        return $pdf->download('data-kunjungan.pdf');
    }

    public function excel()
    {
        return Excel::download(
            new KunjunganExport,
            'data-kunjungan.xlsx'
        );
    }
}
