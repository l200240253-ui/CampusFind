@extends('layout')
@section('title','Sesi berakhir')
@section('body')
<div class="narrow empty">
    <x-i name="clock" size="40"/><h1>Sesi berakhir</h1><p>Muat ulang halaman sebelum mengirim ulang formulir.</p>
    <a class="btn btn-primary" href="{{ route('home') }}">Kembali ke beranda</a>
</div>
@endsection
