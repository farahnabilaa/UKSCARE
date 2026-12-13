@extends('layouts.app')

@section('content')

<h2>Detail Obat</h2>

<div class="card p-3">
    <p>Nama Obat: {{ $obat->nama_obat }}</p>
    <p>Jenis: {{ $obat->jenis }}</p>
    <p>Stok: {{ $obat->stok }}</p>
    <p>Satuan: {{ $obat->satuan }}</p>
</div>

<a href="{{ route('obat.index') }}" class="btn btn-secondary mt-3">
    Kembali
</a>

@endsection