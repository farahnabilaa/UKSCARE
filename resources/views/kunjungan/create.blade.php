@extends('layouts.app')

@section('content')

<h2>Tambah Kunjungan</h2>

<form action="{{ route('kunjungan.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label>Nama Siswa</label>

        <select name="siswa_id" class="form-control">
            <option value="">-- Pilih Siswa --</option>

            @foreach($siswas as $siswa)
                <option value="{{ $siswa->id }}">
                    {{ $siswa->nama }} - {{ $siswa->kelas }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
    <label class="form-label">Keluhan</label>

    <textarea name="keluhan" class="form-control"
        placeholder="Masukkan keluhan">{{ old('keluhan') }}</textarea>

        @error('keluhan')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label>Obat</label>

        <select name="obat_id" class="form-control">
            <option value="">-- Pilih Obat --</option>

            @foreach($obats as $obat)
                <option value="{{ $obat->id }}">
                    {{ $obat->nama_obat }} (Stok: {{ $obat->stok }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
    <label class="form-label">Jumlah Obat</label>

    <input type="number"
        name="jumlah_obat"
        class="form-control"
        value="{{ old('jumlah_obat') }}"
        min="1">

        @error('jumlah_obat')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
    <label class="form-label">Tanggal Kunjungan</label>

    <input type="date"
        name="tanggal_kunjungan"
        class="form-control"
        value="{{ old('tanggal_kunjungan') }}"
        max="{{ date('Y-m-d') }}">

        @error('tanggal_kunjungan')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Simpan</button>

</form>

@endsection