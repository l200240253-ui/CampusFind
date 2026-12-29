@extends('layout')
@section('title','Data Kategori')
@section('body')
<section class="narrow panel">
    <h1>{{ $category->exists?'Ubah':'Tambah' }} kategori</h1>
    <form method="post" class="stack mt-4" action="{{ $category->exists?route('categories.update',$category):route('categories.store') }}">
        @csrf @if($category->exists) @method('PUT') @endif
        <label>Nama kategori<input class="form-control" name="name" value="{{ old('name',$category->name) }}" maxlength="80" required></label>
        <label>Deskripsi<textarea class="form-control" rows="3" name="description" maxlength="240">{{ old('description',$category->description) }}</textarea></label>
        <div class="actions"><button class="btn btn-primary">Simpan</button><a class="btn btn-light" href="{{ route('categories.index') }}">Batal</a></div>
    </form>
</section>
@endsection
