@extends('layout')
@section('title','Dashboard')
@section('body')
@include('shared.nav')
<h1>Dashboard {{ $admin?'admin':'mahasiswa' }}</h1>
<p>{{ auth()->user()->name }} · {{ $admin?'Ringkasan seluruh laporan kampus':'Ringkasan laporan dan klaim saya' }}</p>
<div class="stats">
    @foreach(['Hilang'=>['search','Laporan hilang'],'Temuan'=>['package','Barang temuan'],'Klaim'=>['clipboard-list','Total klaim'],'Menunggu'=>['clock','Klaim menunggu']] as $key=>[$icon,$label])
    <div class="stat"><x-i :name="$icon" size="22"/>{{ $label }}<b>{{ $counts[$key] }}</b></div>
    @endforeach
</div>
@if($counts['Menunggu'])
    <div class="notice mb-4"><x-i name="shield-check"/><div>{{ $counts['Menunggu'] }} klaim menunggu verifikasi. <a href="{{ route('claims.index',['status'=>'Menunggu']) }}">Lihat klaim</a></div></div>
@endif
<h2 id="daftar" class="mb-4">{{ $admin?'Seluruh laporan':'Laporan saya' }}</h2>
@include('items.grid')
@endsection
