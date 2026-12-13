@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- Header Dashboard --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Dashboard</h3>
            <p class="text-muted mb-0">
                Selamat datang di Dashboard UKSCARE
            </p>
        </div>

        <div class="text-end">
            <span class="badge bg-danger-subtle text-danger px-3 py-2">
                {{ now()->format('d M Y') }}
            </span>
        </div>
    </div>


    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        {{-- Total Siswa --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-1">Total Siswa</p>
                        <h3 class="fw-bold mb-0">{{ $totalSiswa }}</h3>
                    </div>

                    <div class="rounded-3 p-3"
                         style="background:#FCE8E8; color:#B91F24;">
                        <i class="bi bi-people fs-3"></i>
                    </div>

                </div>
            </div>
        </div>


        {{-- Total Obat --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-1">Total Obat</p>
                        <h3 class="fw-bold mb-0">{{ $totalObat }}</h3>
                    </div>

                    <div class="rounded-3 p-3"
                         style="background:#FFF0D9; color:#D98B00;">
                        <i class="bi bi-capsule fs-3"></i>
                    </div>

                </div>
            </div>
        </div>


        {{-- Total Kunjungan --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-1">Total Kunjungan</p>
                        <h3 class="fw-bold mb-0">{{ $totalKunjungan }}</h3>
                    </div>

                    <div class="rounded-3 p-3"
                         style="background:#E5F0FF; color:#2878D0;">
                        <i class="bi bi-clipboard2-pulse fs-3"></i>
                    </div>

                </div>
            </div>
        </div>


        {{-- Kunjungan Hari Ini --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-1">Kunjungan Hari Ini</p>
                        <h3 class="fw-bold mb-0">{{ $kunjunganHariIni }}</h3>
                    </div>

                    <div class="rounded-3 p-3"
                         style="background:#E5F6E8; color:#299447;">
                        <i class="bi bi-calendar-check fs-3"></i>
                    </div>

                </div>
            </div>
        </div>

    </div>


    {{-- Bagian Tabel --}}
    <div class="row g-3">

        {{-- Kunjungan Terbaru --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white border-0 p-3">
                    <h5 class="fw-bold mb-0">Kunjungan Terbaru</h5>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>Keluhan</th>
                                    <th>Obat</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($kunjunganTerbaru as $index => $kunjungan)

                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td class="fw-semibold">
                                            {{ $kunjungan->siswa->nama ?? '-' }}
                                        </td>

                                        <td>
                                            {{ Str::limit($kunjungan->keluhan, 25) }}
                                        </td>

                                        <td>
                                            {{ $kunjungan->obat->nama_obat ?? '-' }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d/m/Y') }}
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            Belum ada data kunjungan
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>
                    </div>

                </div>

                <div class="card-footer bg-white border-0 text-end p-3">
                    <a href="{{ route('kunjungan.index') }}"
                       class="text-danger text-decoration-none fw-semibold">
                        Lihat Semua Kunjungan →
                    </a>
                </div>

            </div>

        </div>


        {{-- Stok Obat Menipis --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0 p-3">
                    <h5 class="fw-bold mb-0">Stok Obat Menipis</h5>
                </div>

                <div class="card-body">

                    @forelse ($stokMenipis as $obat)

                        <div class="d-flex justify-content-between align-items-center border-bottom py-3">

                            <div>
                                <div class="fw-semibold">
                                    {{ $obat->nama_obat }}
                                </div>

                                <small class="text-muted">
                                    {{ $obat->jenis }}
                                </small>
                            </div>

                            <span class="badge bg-danger-subtle text-danger">
                                {{ $obat->stok }} {{ $obat->satuan }}
                            </span>

                        </div>

                    @empty

                        <div class="text-center text-muted py-4">
                            <i class="bi bi-check-circle text-success fs-2"></i>

                            <p class="mt-2 mb-0">
                                Semua stok obat masih aman
                            </p>
                        </div>

                    @endforelse

                </div>

                <div class="card-footer bg-white border-0 text-end p-3">
                    <a href="{{ route('obat.index') }}"
                       class="text-danger text-decoration-none fw-semibold">
                        Lihat Data Obat →
                    </a>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection