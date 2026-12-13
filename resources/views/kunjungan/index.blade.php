@extends('layouts.app')

@section('content')

    <div class="container-fluid">

        

    <h2 class="mb-4">Data Kunjungan UKS</h2>

    {{-- Tombol Tambah --}}
   <div class="d-flex align-items-center gap-2 mb-3">

    <a href="{{ route('kunjungan.create') }}" class="btn btn-success">
        + Tambah Kunjungan
    </a>

    <a href="{{ route('kunjungan.export.pdf') }}" class="btn btn-danger">
        Export PDF
    </a>

    <a href="{{ route('kunjungan.export.excel') }}" class="btn btn-primary">
        Export Excel
    </a>

</div>

    {{-- Pencarian dan Filter --}}
    <form action="{{ route('kunjungan.index') }}" method="GET" class="mb-3">
        <div class="row">

            <div class="col-md-5">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama siswa..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-4">
                <input type="date"
                       name="tanggal"
                       class="form-control"
                       value="{{ request('tanggal') }}">
            </div>

            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">
                    Cari
                </button>

                <a href="{{ route('kunjungan.index') }}"
                   class="btn btn-secondary">
                    Reset
                </a>
            </div>

        </div>
    </form>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel --}}
    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle">

            <thead class="table-success">
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Keluhan</th>
                    <th>Obat</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($kunjungans as $kunjungan)

                    <tr>
                        <td>{{ $kunjungans->firstItem() + $loop->index }}</td>

                        <td>
                            {{ $kunjungan->siswa->nama ?? '-' }}
                        </td>

                        <td>
                            {{ $kunjungan->keluhan }}
                        </td>

                        <td>
                            {{ $kunjungan->obat->nama_obat ?? '-' }}
                        </td>

                        <td>
                            {{ $kunjungan->jumlah_obat }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d/m/Y') }}
                        </td>

                        <td>
                            <a href="{{ route('kunjungan.show', $kunjungan->id) }}"
                               class="btn btn-info btn-sm">
                                Detail
                            </a>

                            <a href="{{ route('kunjungan.edit', $kunjungan->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('kunjungan.destroy', $kunjungan->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data kunjungan ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>

                            </form>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada data kunjungan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $kunjungans->links() }}
    </div>

</div>

@endsection