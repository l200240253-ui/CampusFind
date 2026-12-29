@extends('layout')
@section('title','Kategori')
@section('body')
@include('shared.nav')
<div class="title-row mb-4"><h1>Kategori barang</h1><a href="{{ route('categories.create') }}" class="btn btn-primary"><x-i name="plus"/>Tambah kategori</a></div>
<div class="table-responsive">
<table class="table">
    <thead><tr><th>Nama</th><th>Deskripsi</th><th>Laporan</th><th>Tindakan</th></tr></thead>
    <tbody>
    @forelse($categories as $cat)
    <tr><td>{{ $cat->name }}</td><td>{{ $cat->description }}</td><td>{{ $cat->lost_reports_count+$cat->found_items_count }}</td><td>@include('admin.actions',['name'=>'categories','entry'=>$cat])</td></tr>
    @empty<tr><td colspan="4">Belum ada kategori.</td></tr>@endforelse
    </tbody>
</table>
</div>
{{ $categories->links('shared.pager') }}
@endsection
