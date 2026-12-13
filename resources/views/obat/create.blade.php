@extends('layouts.app')

@section('content')

<h2>Tambah Obat</h2>

<form action="{{ route('obat.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label>Nama Obat</label>
        <input type="text" name="nama_obat" class="form-control">
    </div>

    <div class="mb-3">
        <label>Jenis</label>
        <input type="text" name="jenis" class="form-control">
    </div>

    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control">
    </div>

    <div class="mb-3">
        <label>Satuan</label>
        <input type="text" name="satuan" class="form-control">
    </div>

    <button class="btn btn-success">Simpan</button>

</form>

@endsection