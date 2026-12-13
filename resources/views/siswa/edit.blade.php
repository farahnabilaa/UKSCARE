
@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Edit Data Siswa</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="{{ route('siswa.update', $siswa->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Siswa</label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="{{ old('nama', $siswa->nama) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelas</label>

                    <input type="text"
                           name="kelas"
                           class="form-control"
                           value="{{ old('kelas', $siswa->kelas) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>

                    <select name="jenis_kelamin"
                            class="form-select"
                            required>

                        <option value="Laki-laki"
                            {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                            Laki-laki
                        </option>

                        <option value="Perempuan"
                            {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                            Perempuan
                        </option>

                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Data
                </button>

                <a href="{{ route('siswa.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
