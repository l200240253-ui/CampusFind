@extends('layout')
@section('title','Detail Klaim')
@section('body')
@include('shared.nav')
@php($item=$claim->foundItem)
@php($admin=auth()->user()->isAdmin())
<div class="medium">
    <div class="title-row mb-4"><h1 class="mb-0">Klaim #{{ $claim->id }}</h1><x-status :value="$claim->status"/></div>
    <div class="fieldset">
        <section class="panel">
            <h2>Barang temuan</h2>
            <div class="big-photo mb-3"><x-photo :path="$item->photo" :id="$item->id" :name="$item->item_name" kind="temuan"/></div>
            <h3><a href="{{ $item->url() }}">{{ $item->item_name }}</a></h3>
            <p>{{ $item->description }}</p>
            <div class="meta"><x-i name="map-pin"/>{{ $item->found_location }}</div>
            <div class="meta"><x-i name="calendar-days"/>{{ $item->found_date->translatedFormat('j F Y') }}</div>
            @if($admin || $claim->status==='Disetujui')
                <div class="meta"><x-i name="lock-keyhole"/>Penyimpanan · {{ $item->storage_location }}</div>
            @endif
            @if($admin)<div class="meta"><x-i name="phone"/>Penemu · {{ $item->user->name }} · {{ $item->user->no_hp }}</div>@endif
        </section>
        <section class="panel">
            <h2>Bukti kepemilikan</h2>
            <strong>{{ $claim->user->name }}</strong>
            <div class="muted">{{ $claim->created_at->translatedFormat('j F Y, H:i') }} WIB</div>
            @if($admin)
                <div class="meta"><x-i name="contact"/>{{ $claim->user->nim }} · {{ $claim->user->no_hp }}</div>
                <div class="meta"><x-i name="mail"/>{{ $claim->user->email }}</div>
            @endif
            <p class="long mt-3">{{ $claim->proof_description }}</p>
            @if($claim->proof_photo)<a href="{{ route('claims.proof',$claim) }}" target="_blank" rel="noopener"><img class="preview mb-3" src="{{ route('claims.proof',$claim) }}" alt="Bukti kepemilikan"></a>@endif
            @if(!$claim->pending())
                <hr><h3>Keputusan admin</h3>
                <p class="long">{{ $claim->admin_note?:'Klaim telah disetujui.' }}</p>
                <div class="muted">{{ $claim->reviewer?->name }} · {{ $claim->reviewed_at?->translatedFormat('j F Y, H:i') }} WIB</div>
                @if(!$admin && !$item->finished())<a href="{{ route('claims.create',$item) }}" class="btn btn-primary mt-3">Ajukan kembali</a>@endif
            @elseif(!$admin)
            <div class="actions">
                <a href="{{ route('claims.edit',$claim) }}" class="btn btn-light">Ubah klaim</a>
                <form method="post" action="{{ route('claims.destroy',$claim) }}" data-confirm="Batalkan klaim dan hapus buktinya?">@csrf @method('DELETE')<button class="btn btn-outline-danger">Batalkan klaim</button></form>
            </div>
            @else
            <hr>
            <form method="post" action="{{ route('claims.review',$claim) }}" class="stack" data-confirm="Simpan keputusan ini? Keputusan tidak dapat diubah.">
                @csrf @method('PATCH')
                <label>Catatan admin<textarea class="form-control" rows="3" name="admin_note" maxlength="1000" placeholder="Wajib diisi jika ditolak">{{ old('admin_note') }}</textarea></label>
                <div class="notice"><x-i name="info"/>Setujui setelah serah terima. Status barang langsung menjadi Dikembalikan dan klaim lain yang masih menunggu akan ditolak.</div>
                <div class="actions"><button class="btn btn-primary" name="status" value="Disetujui">Setujui klaim</button><button class="btn btn-outline-danger" name="status" value="Ditolak">Tolak</button></div>
            </form>
            @endif
        </section>
    </div>
</div>
@endsection
