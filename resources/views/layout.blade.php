<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Barang Hilang dan Temuan') · CampusFind</title>
    <link rel="icon" href="{{ asset('assets/logo.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('assets/vendor/jakarta.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
    <script defer src="{{ asset('assets/vendor/bootstrap.bundle.min.js') }}"></script>
    <script defer src="{{ asset('assets/app.js') }}"></script>
</head>
<body>
<header class="top">
<nav class="wrap bar" aria-label="Navigasi utama">
    <a href="{{ route('home') }}" class="brand"><img width="38" height="40" src="{{ asset('assets/logo.svg') }}" alt=""><span>Campus<span>Find</span></span></a>
    <div class="desktop links">
        <a class="{{ request()->routeIs('home')?'current':'' }}" href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('home') }}#daftar">Daftar Barang</a>
        <a class="{{ request()->routeIs('guide')?'current':'' }}" href="{{ route('guide') }}">Panduan</a>
    </div>
    <div class="d-flex align-items-center gap-3">
        @guest
        <a href="{{ route('login') }}" class="login-link">Masuk</a>
        @else
        <div class="dropdown desktop">
            <button class="profile" data-bs-toggle="dropdown" aria-expanded="false">
                <x-i name="circle-user-round" size="22"/> {{ Str::limit(Str::before(auth()->user()->name,' '),11) }} <x-i name="chevron-down" size="16"/>
            </button>
            <div class="dropdown-menu dropdown-menu-end">@include('shared.account')</div>
        </div>
        @endguest
        <a href="{{ route('report') }}" class="btn btn-primary report-link"><x-i name="plus" size="20"/> <span>Buat Laporan</span></a>
        <button class="mobile plain" data-bs-toggle="collapse" data-bs-target="#mobile-nav" aria-label="Menu navigasi" aria-expanded="false"><x-i name="menu" size="24"/></button>
    </div>
</nav>
<div id="mobile-nav" class="collapse mobile-menu wrap">
    <a class="dropdown-item" href="{{ route('home') }}">Beranda</a>
    <a class="dropdown-item" href="{{ route('home') }}#daftar">Daftar Barang</a>
    <a class="dropdown-item" href="{{ route('guide') }}">Panduan</a>
    @auth @include('shared.account') @else <a class="dropdown-item" href="{{ route('register') }}">Daftar akun</a> @endauth
</div>
</header>
<main class="wrap">
    @if(session('success'))<div class="alert alert-success mt-4" role="status">{{ session('success') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger mt-4" role="alert">
            @foreach(array_unique($errors->all()) as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif
    @yield('body')
</main>
<footer><div class="wrap d-flex align-items-center justify-content-between gap-2 flex-wrap">
    <span>© {{ date('Y') }} CampusFind</span><span>Universitas Muhammadiyah Surakarta</span>
</div></footer>
</body>
</html>
