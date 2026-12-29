@extends('layout')
@section('title','Daftar')
@section('body')
<section class="narrow panel">
    <h1>Buat akun mahasiswa</h1>
    <p>Gunakan NIM dan nomor HP aktif untuk keperluan verifikasi.</p>
    <form method="post" action="{{ route('register') }}" class="fieldset mt-4">
        @csrf
        @include('shared.account-form')
        <button class="btn btn-primary wide">Daftar</button>
    </form>
    <p class="text-center mt-4">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</section>
@endsection
