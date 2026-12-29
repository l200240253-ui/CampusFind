@extends('layout')
@section('title',$item->item_name)
@section('body')
<div class="crumbs"><a href="{{ route('home') }}#daftar">Daftar barang</a> <x-i name="chevron-right" size="16"/> Detail barang {{ $kind }}</div>
<section class="details">
    <div class="big-photo"><x-photo :path="$item->photo" :name="$item->item_name" :kind="$kind" :id="$item->id"/></div>
    <div class="panel">
        <x-status :value="$item->status"/>
        <h1 class="mt-3">{{ $item->item_name }}</h1>
        <div class="meta"><x-i name="tag"/>{{ $item->category->name }}</div>
        <div class="meta"><x-i name="map-pin"/>{{ $item->{$item::LOCATION} }}</div>
        <div class="meta"><x-i name="calendar-days"/>{{ $item->{$item::DATE}->translatedFormat('j F Y') }} {{ $item->event_time?' · '.substr($item->event_time,0,5).' WIB':'' }}</div>
        <hr>
        <h3>Ciri-ciri barang</h3><p class="long">{{ $item->description }}</p>
        @if($item->isFound() && ($manage || $claim?->status==='Disetujui'))
            <div class="meta"><x-i name="lock-keyhole"/><div><strong>Lokasi penyimpanan</strong><br>{{ $item->storage_location }}</div></div>
        @endif
        @if($manage || (!$item->isFound() && auth()->check() && $item->share_contact && !$item->finished()))
            <div class="meta"><x-i name="phone"/><span>Pelapor · {{ $item->user->name }} · {{ $item->user->no_hp }}</span></div>
        @endif
        @if($claim)
            <p><a href="{{ route('claims.show',$claim) }}">Lihat klaim saya · {{ $claim->status }}</a></p>
        @endif
        @if(!$item->finished())
            @if($manage)
                @php($hasClaims=$item->isFound() && $item->claims()->exists())
                @php($waiting=$hasClaims && $item->claims()->where('status','Menunggu')->exists())
                @if($waiting)<p class="notice"><x-i name="shield-check"/>Laporan dikunci selama verifikasi klaim.</p>@endif
                <div class="actions mt-4">
                    @if(!$item->isFound())
                    <form method="post" action="{{ route('items.close',$item) }}" data-confirm="Barang sudah kamu terima kembali? Laporan akan ditutup.">@csrf @method('PATCH')<button class="btn btn-primary">Barang sudah kembali</button></form>
                    @elseif($hasClaims && auth()->user()->isAdmin())
                    <a class="btn btn-primary" href="{{ route('claims.index') }}">Lihat daftar klaim</a>
                    @endif
                    @unless($waiting)<a class="btn btn-light" href="{{ $item->url('edit') }}"><x-i name="pencil" size="16"/> Ubah</a>@endunless
                    @unless($hasClaims)<form method="post" action="{{ $item->url('destroy') }}" data-confirm="Hapus laporan ini beserta fotonya?">@csrf @method('DELETE')<button class="btn btn-outline-danger">Hapus</button></form>@endunless
                </div>
            @elseif($item->isFound() && !$claim?->pending())
                <a class="btn btn-primary" href="{{ route('claims.create',$item) }}"><x-i name="shield-check"/> {{ auth()->guest()?'Masuk untuk mengajukan klaim':'Ajukan klaim' }}</a>
            @elseif(!$item->isFound())
                <div class="notice"><x-i name="hand-heart"/><div>Menemukan barang ini? {{ $item->share_contact && auth()->guest()?'Masuk untuk melihat kontak pelapor atau catat sebagai temuan.':'Catat sebagai temuan agar pemilik dapat mengajukan klaim.' }}</div></div>
                <a class="btn btn-primary mt-3" href="{{ route('items.create','temuan') }}">Catat barang temuan</a>
            @endif
        @endif
    </div>
</section>
@endsection
