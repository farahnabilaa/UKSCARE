
@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Data Siswa</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <a href="{{ route('siswa.create') }}"
       class="btn btn-success mb-3">
        + Tambah Siswa
    </a>

    {{-- Pencarian dan filter kelas --}}
    <form action="{{ route('siswa.index') }}"
          method="GET"
          class="row mb-3">

        <div class="col-md-5 mb-2">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari nama siswa..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-4 mb-2">
            <select name="kelas" class="form-select">
                <option value="">Semua Kelas</option>

                @foreach($kelasList as $kelas)
                    <option value="{{ $kelas }}"
                        {{ request('kelas') == $kelas ? 'selected' : '' }}>
                        {{ $kelas }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3 mb-2">
            <button type="submit" class="btn btn-primary">
                Cari
            </button>

            <a href="{{ route('siswa.index') }}"
               class="btn btn-secondary">
                Reset
            </a>
        </div>

    </form>

    {{-- Tabel data siswa --}}
    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead class="table-success">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jenis Kelamin</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($siswas as $siswa)

                    <tr>
                        <td>
                            {{ $siswas->firstItem() + $loop->index }}
                        </td>

                        <td>{{ $siswa->nama }}</td>

                        <td>{{ $siswa->kelas }}</td>

                        <td>{{ $siswa->jenis_kelamin }}</td>

                        <td>
                            <a href="{{ route('siswa.show', $siswa->id) }}"
                               class="btn btn-info btn-sm">
                                Detail
                            </a>

                            <a href="{{ route('siswa.edit', $siswa->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('siswa.destroy', $siswa->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus siswa ini?')">
                                    Hapus
                                </button>

                            </form>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            Data siswa belum tersedia.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $siswas->links() }}

</div>

@endsection
