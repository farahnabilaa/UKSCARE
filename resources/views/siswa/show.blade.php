
@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Detail Data Siswa</h2>

    <div class="card mb-4">

        <div class="card-header bg-success text-white">
            Informasi Siswa
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="30%">ID Siswa</th>
                    <td>{{ $siswa->id }}</td>
                </tr>

                <tr>
                    <th>Nama</th>
                    <td>{{ $siswa->nama }}</td>
                </tr>

                <tr>
                    <th>Kelas</th>
                    <td>{{ $siswa->kelas }}</td>
                </tr>

                <tr>
                    <th>Jenis Kelamin</th>
                    <td>{{ $siswa->jenis_kelamin }}</td>
                </tr>

            </table>

        </div>
    </div>

    <div class="card">

        <div class="card-header bg-primary text-white">
            Riwayat Kunjungan
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Obat</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($siswa->kunjungans as $kunjungan)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $kunjungan->obat->nama_obat ?? 'Tidak tersedia' }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="2" class="text-center">
                                    Belum ada riwayat kunjungan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

    <a href="{{ route('siswa.index') }}"
       class="btn btn-secondary mt-3">
        Kembali
    </a>

</div>

@endsection
