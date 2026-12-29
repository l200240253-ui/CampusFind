@extends('layout')
@section('title','Klaim Kepemilikan')
@section('body')
@include('shared.nav')
<h1>{{ auth()->user()->isAdmin()?'Verifikasi klaim':'Klaim saya' }}</h1>
<div class="pills my-4">
    @foreach(['','Menunggu','Disetujui','Ditolak'] as $status)
    <a href="{{ route('claims.index',['status'=>$status?:null]) }}" class="{{ (request('status')??'')===$status?'active':'' }}">{{ $status?:'Semua' }}</a>
    @endforeach
</div>
<div class="stack">
    @forelse($claims as $claim)
    @php($item=$claim->foundItem)
    <a class="row-link" href="{{ route('claims.show',$claim) }}">
        <div class="thumb"><x-photo :path="$item->photo" :id="$item->id" :name="$item->item_name" kind="temuan"/></div>
        <div class="flex-grow-1"><h3 class="mb-1">{{ $item->item_name }}</h3><div class="muted">#{{ $claim->id }} · {{ $claim->user->name }} · {{ $claim->created_at->translatedFormat('j F Y, H:i') }} WIB</div></div>
        <x-status :value="$claim->status"/><x-i name="chevron-right"/>
    </a>
    @empty
    <div class="empty"><x-i name="clipboard-list" size="36"/><h3>Belum ada klaim {{ strtolower(request('status')??'') }}</h3><a href="{{ route('home',['status'=>'Ditemukan']) }}#daftar">Cari barang temuan</a></div>
    @endforelse
</div>
{{ $claims->links('shared.pager') }}
@endsection
