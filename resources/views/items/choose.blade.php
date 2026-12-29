@extends('layout')
@section('title','Buat Laporan')
@section('body')
<section class="narrow">
    <h1>Buat laporan</h1><p>Pilih jenis laporan sesuai kejadian.</p>
    <div class="fieldset mt-4">
        <a class="choice" href="{{ route('items.create','hilang') }}"><span class="highlight"><x-i name="search" size="26"/></span><h2>Saya kehilangan barang</h2><p>Bagikan ciri barang dan lokasi terakhir kamu melihatnya.</p></a>
        <a class="choice" href="{{ route('items.create','temuan') }}"><span class="highlight"><x-i name="package" size="26"/></span><h2>Saya menemukan barang</h2><p>Catat lokasi penemuan dan tempat barang disimpan.</p></a>
    </div>
</section>
@endsection
