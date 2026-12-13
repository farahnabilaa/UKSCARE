@extends('layouts.app')

@section('content')

<h2>Detail Kunjungan</h2>

<div class="card p-3">

    <p>Nama Siswa: {{ $kunjungan->siswa->nama }}</p>

    <p>Kelas: {{ $kunjungan->siswa->kelas }}</p>

    <p>Keluhan: {{ $kunjungan->keluhan }}</p>

    <p>Obat: {{ $kunjungan->obat->nama_obat }}</p>

    <p>Jumlah Obat: {{ $kunjungan->jumlah_obat }}</p>

    <p>Tanggal: {{ $kunjungan->tanggal_kunjungan }}</p>

    <p>Keterangan: {{ $kunjungan->keterangan }}</p>

</div>

<a href="{{ route('kunjungan.index') }}" class="btn btn-secondary mt-3">
    Kembali
</a>

@endsection