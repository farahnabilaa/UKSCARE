@extends('layouts.app')

@section('content')

<h2>Edit Kunjungan</h2>

<form action="{{ route('kunjungan.update', $kunjungan->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Siswa</label>

        <select name="siswa_id" class="form-control">

            @foreach($siswas as $siswa)
                <option value="{{ $siswa->id }}"
                    {{ $kunjungan->siswa_id == $siswa->id ? 'selected' : '' }}>
                    {{ $siswa->nama }}
                </option>
            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label>Keluhan</label>
        <textarea name="keluhan" class="form-control">{{ $kunjungan->keluhan }}</textarea>
    </div>

    <div class="mb-3">
        <label>Obat</label>

        <select name="obat_id" class="form-control">

            @foreach($obats as $obat)
                <option value="{{ $obat->id }}"
                    {{ $kunjungan->obat_id == $obat->id ? 'selected' : '' }}>
                    {{ $obat->nama_obat }}
                </option>
            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label>Jumlah Obat</label>
        <input type="number" name="jumlah_obat" class="form-control"
               value="{{ $kunjungan->jumlah_obat }}">
    </div>

    <div class="mb-3">
        <label>Tanggal</label>
        <input type="date" name="tanggal_kunjungan" class="form-control"
               value="{{ $kunjungan->tanggal_kunjungan }}">
    </div>

    <div class="mb-3">
        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control">{{ $kunjungan->keterangan }}</textarea>
    </div>

    <button class="btn btn-primary">Update</button>

</form>

@endsection