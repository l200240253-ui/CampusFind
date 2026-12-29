@extends('layout')
@section('body')
@php($filtered=request()->anyFilled(['category','date','location']))
<section class="hero">
    <div class="copy">
        <h1>Barang hilang? <span>Temukan di sini.</span></h1>
        <p>Cari dan laporkan barang hilang atau temuan di kampus UMS.</p>
        <form action="{{ route('home') }}#daftar" class="searchbar" role="search" id="search">
            <x-i name="search" size="23"/>
            <input type="search" name="q" value="{{ request('q') }}" maxlength="100" placeholder="Cari nama barang, lokasi, atau ciri-ciri..." aria-label="Cari barang">
            @foreach(['category','date','location','sort','status'] as $key)
                @if(request()->filled($key))<input type="hidden" name="{{ $key }}" value="{{ request($key) }}">@endif
            @endforeach
            <button class="btn btn-primary">Cari</button>
        </form>
    </div>
    <img src="{{ asset('assets/hero.webp') }}" class="art" alt="" fetchpriority="high">
</section>
<section id="daftar">
    <div class="title-row">
        <h2>Daftar Barang</h2>
        <div class="tools">
            <button type="button" class="btn btn-light {{ $filtered?'on':'' }}" data-bs-toggle="collapse" data-bs-target="#filters" aria-expanded="{{ $filtered?'true':'false' }}"><x-i name="sliders-horizontal" size="17"/> Filter{{ $filtered?' ('.count(array_filter(request()->only('date','category','location'))).')':'' }}</button>
            <div class="dropdown">
                <button class="btn btn-light" data-bs-toggle="dropdown" aria-expanded="false"><x-i name="arrow-down-wide-narrow"/> {{ ['baru'=>'Terbaru','lama'=>'Terlama','az'=>'Nama A–Z'][request('sort')?:'baru'] }} <x-i name="chevron-down" size="16"/></button>
                <div class="dropdown-menu dropdown-menu-end">
                    @foreach(['baru'=>'Terbaru','lama'=>'Terlama','az'=>'Nama A–Z'] as $key=>$label)
                    <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort'=>$key,'page'=>null]) }}#daftar">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="collapse {{ $filtered?'show':'' }}" id="filters">
        <form class="filterbox" action="{{ route('home') }}#daftar">
            @foreach(['q','status','sort'] as $key)@if(request()->filled($key))<input type="hidden" name="{{ $key }}" value="{{ request($key) }}">@endif @endforeach
            <label>Kategori<select name="category" class="form-select"><option value="">Semua kategori</option>
            @foreach($categories as $cat)<option value="{{ $cat->id }}" @selected($cat->id==request('category'))>{{ $cat->name }}</option>@endforeach</select></label>
            <label>Lokasi<input class="form-control" name="location" value="{{ request('location') }}" placeholder="Contoh: kantin" maxlength="150"></label>
            <label>Tanggal kejadian<input type="date" class="form-control" name="date" value="{{ request('date') }}" max="{{ now()->toDateString() }}"></label>
            <button class="btn btn-primary">Terapkan</button>
            <a class="btn btn-light" href="{{ route('home') }}#daftar">Atur ulang</a>
        </form>
    </div>
    <div class="tab-row">
        <div class="pills" aria-label="Status barang">
            @foreach([''=>'Semua','Hilang'=>'Hilang','Ditemukan'=>'Ditemukan','Dikembalikan'=>'Dikembalikan'] as $key=>$label)
                <a href="{{ request()->fullUrlWithQuery(['status'=>$key?:null,'page'=>null]) }}#daftar" @if((request('status')??'')===$key)class="active" aria-current="true"@endif>{{ $label }}</a>
            @endforeach
        </div>
        @if(request()->filled('q'))<a class="remove-filter" href="{{ request()->fullUrlWithQuery(['q'=>null,'page'=>null]) }}#daftar">“{{ Str::limit(request('q'),30) }}” <x-i name="x" size="15"/></a>@endif
        <span class="counter">{{ $items->total() }} barang</span>
    </div>
    @include('items.grid')
</section>
@endsection
