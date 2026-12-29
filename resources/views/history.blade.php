@extends('layout')
@section('title','Riwayat')
@section('body')
@include('shared.nav')
<h1>Riwayat aktivitas</h1>
<div class="panel mt-4">
@forelse($activities as $activity)
    <div class="meta"><x-i name="history"/><div><strong>{{ $activity->message }}</strong>
        <div class="muted">{{ $activity->created_at->translatedFormat('j F Y, H:i') }} WIB
            @if(auth()->user()->isAdmin()) · {{ $activity->actor?->name??'Akun dihapus' }} @endif
        </div>
    </div></div>
    @unless($loop->last)<hr>@endunless
@empty<p>Belum ada aktivitas.</p>@endforelse
</div>
{{ $activities->links('shared.pager') }}
@endsection
