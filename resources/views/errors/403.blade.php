@extends('layout')
@section('title','Akses terbatas')
@section('body')
<div class="narrow empty">
    <x-i name="lock-keyhole" size="40"/><h1>Akses terbatas</h1>
    <p>Akunmu tidak memiliki izin untuk membuka halaman atau mengubah data ini.</p>
    <a class="btn btn-primary" href="{{ route('home') }}">Kembali ke beranda</a>
</div>
@endsection
