@extends('layout')
@section('title','Halaman tidak ditemukan')
@section('body')
<div class="narrow empty">
    <x-i name="search-x" size="40"/><h1>Halaman tidak ditemukan</h1>
    <p>Periksa alamat atau cari kembali barang di daftar laporan.</p>
    <a class="btn btn-primary" href="{{ route('home') }}">Kembali ke beranda</a>
</div>
@endsection
