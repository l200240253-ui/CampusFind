@extends('layout')
@section('title','Laporan Barang')
@section('body')
@php($found=$item->isFound())
<section class="narrow panel">
    <h1>{{ $item->exists?'Ubah laporan':($found?'Catat barang temuan':'Laporkan barang hilang') }}</h1>
    <p>Nama, ciri-ciri, lokasi kejadian, dan foto akan tampil di daftar barang.</p>
    <form method="post" enctype="multipart/form-data" class="fieldset mt-4" action="{{ $item->exists?$item->url('update'):route('items.store',$kind) }}">
        @csrf
        @if($item->exists) @method('PUT') @endif
        <label>Nama barang<input class="form-control" required maxlength="100" name="item_name" placeholder="Contoh: Dompet hitam" value="{{ old('item_name',$item->item_name) }}"></label>
        <label>Kategori<select class="form-select" name="category_id" required><option value="">Pilih kategori</option>
            @foreach($categories as $cat)<option value="{{ $cat->id }}" @selected(old('category_id',$item->category_id)==$cat->id)>{{ $cat->name }}</option>@endforeach
        </select></label>
        <label class="wide">Ciri-ciri barang<textarea name="description" class="form-control" rows="4" minlength="5" maxlength="2000" placeholder="Warna, bahan, bentuk, dan kondisi barang" required>{{ old('description',$item->description) }}</textarea></label>
        <label class="wide">{{ $found?'Lokasi ditemukan':'Lokasi terakhir terlihat' }}<input class="form-control" required name="{{ $item::LOCATION }}" maxlength="150" placeholder="Contoh: Perpustakaan Pusat, lantai 2" value="{{ old($item::LOCATION,$item->{$item::LOCATION}) }}"></label>
        <label>{{ $found?'Tanggal ditemukan':'Tanggal hilang' }}<input class="form-control" type="date" name="{{ $item::DATE }}" value="{{ old($item::DATE,$item->{$item::DATE}?->toDateString()??today()->toDateString()) }}" required max="{{ today()->toDateString() }}"></label>
        <label>Jam kejadian (WIB, opsional)<input class="form-control" type="time" name="event_time" value="{{ old('event_time',substr($item->event_time??'',0,5)) }}"></label>
        @if($found)
        <label class="wide">Lokasi penyimpanan<input class="form-control" required maxlength="150" name="storage_location" placeholder="Contoh: Pos keamanan Kampus 2" value="{{ old('storage_location',$item->storage_location) }}"><span class="form-text">Hanya terlihat oleh pelapor, admin, dan pemilik yang klaimnya disetujui.</span></label>
        @else
        <label class="wide form-check fw-medium"><input type="hidden" name="share_contact" value="0"><input class="form-check-input" type="checkbox" value="1" name="share_contact" @checked(old('share_contact',$item->share_contact))> Izinkan pengguna yang sudah masuk melihat nomor HP pelapor untuk menghubungi saat menemukan barang.</label>
        @endif
        @include('shared.upload',['field'=>'photo','label'=>'Foto barang','existing'=>$item->photo])
        <div class="notice wide"><x-i name="lock-keyhole"/>Jangan tampilkan NIM, nomor kartu, nomor seri lengkap, atau informasi sensitif di foto dan deskripsi. Sisakan ciri khusus untuk verifikasi.</div>
        <div class="actions wide">
            <button class="btn btn-primary">{{ $item->exists?'Simpan perubahan':'Kirim laporan' }}</button>
            <a class="btn btn-light" href="{{ $item->exists?$item->url():route('dashboard') }}">Batal</a>
        </div>
    </form>
</section>
@endsection
