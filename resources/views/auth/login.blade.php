@extends('layout')
@section('title','Masuk')
@section('body')
<section class="panel authbox">
    <h1>Masuk ke CampusFind</h1>
    <p>Kelola laporan dan pantau proses klaim barang.</p>
    <form method="post" action="{{ route('login') }}" class="stack mt-4">
        @csrf
        <label>Email<input class="form-control" type="email" name="email" autocomplete="email" required autofocus value="{{ old('email') }}"></label>
        <label>Kata sandi<input class="form-control" type="password" name="password" autocomplete="current-password" required></label>
        <label class="form-check fw-medium"><input class="form-check-input" type="checkbox" name="remember"> Ingat saya di perangkat ini</label>
        <button class="btn btn-primary">Masuk</button>
    </form>
    <p class="text-center mt-4">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
</section>
@endsection
