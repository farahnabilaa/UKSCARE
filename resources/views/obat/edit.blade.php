@extends('layouts.app')

@section('content')

<h2>Edit Obat</h2>

<form action="{{ route('obat.update', $obat->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Obat</label>
        <input type="text" name="nama_obat" class="form-control"
               value="{{ $obat->nama_obat }}">
    </div>

    <div class="mb-3">
        <label>Jenis</label>
        <input type="text" name="jenis" class="form-control"
               value="{{ $obat->jenis }}">
    </div>

    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control"
               value="{{ $obat->stok }}">
    </div>

    <div class="mb-3">
        <label>Satuan</label>
        <input type="text" name="satuan" class="form-control"
               value="{{ $obat->satuan }}">
    </div>

    <button class="btn btn-primary">Update</button>

</form>

@endsection