@extends('layouts.app')

@section('content')

<h2>Data Obat</h2>

<a href="{{ route('obat.create') }}" class="btn btn-success mb-3">
    + Tambah Obat
</a>

<table class="table table-bordered table-striped">
    <thead class="table-primary">
        <tr>
            <th>No</th>
            <th>Nama Obat</th>
            <th>Jenis</th>
            <th>Stok</th>
            <th>Satuan</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($obats as $obat)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $obat->nama_obat }}</td>
            <td>{{ $obat->jenis }}</td>
            <td>{{ $obat->stok }}</td>
            <td>{{ $obat->satuan }}</td>

            <td>
                <a href="{{ route('obat.edit', $obat->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('obat.destroy', $obat->id) }}"
                      method="POST" class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus obat?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection