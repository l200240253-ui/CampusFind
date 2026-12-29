@extends('layout')
@section('title','Data Pengguna')
@section('body')
<section class="narrow panel">
    <h1>{{ $account->exists?'Ubah':'Tambah' }} pengguna</h1>
    <form method="post" class="fieldset mt-4" action="{{ $account->exists?route('users.update',$account):route('users.store') }}">
        @csrf @if($account->exists) @method('PUT') @endif
        @include('shared.account-form')
        <div class="actions wide"><button class="btn btn-primary">Simpan</button><a class="btn btn-light" href="{{ route('users.index') }}">Batal</a></div>
    </form>
</section>
@endsection
