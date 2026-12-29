@extends('layout')
@section('title','Pengguna')
@section('body')
@include('shared.nav')
<div class="title-row"><h1>Pengguna</h1><a class="btn btn-primary" href="{{ route('users.create') }}"><x-i name="plus"/>Tambah pengguna</a></div>
<form method="get" action="{{ route('users.index') }}" class="d-flex gap-2 my-4">
    <input type="search" name="q" class="form-control" maxlength="100" placeholder="Nama, NIM, atau email" value="{{ request('q') }}" aria-label="Cari pengguna">
    <button class="btn btn-light">Cari</button>
</form>
<div class="table-responsive">
<table class="table">
    <thead><tr><th>Nama</th><th>NIM</th><th>Email</th><th>No. HP</th><th>Peran</th><th>Tindakan</th></tr></thead>
    <tbody>
    @forelse($users as $entry)
    <tr><td>{{ $entry->name }}</td><td>{{ $entry->nim?:'–' }}</td><td>{{ $entry->email }}</td><td>{{ $entry->no_hp }}</td><td>{{ ucfirst($entry->role) }}</td><td>@include('admin.actions',['name'=>'users'])</td></tr>
    @empty<tr><td colspan="6">Pengguna tidak ditemukan.</td></tr>@endforelse
    </tbody>
</table>
</div>
{{ $users->links('shared.pager') }}
@endsection
