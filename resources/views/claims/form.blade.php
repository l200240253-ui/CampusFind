@extends('layout')
@section('title','Klaim Kepemilikan')
@section('body')
<section class="narrow panel">
    <h1>{{ $claim->exists?'Ubah klaim':'Ajukan klaim' }}</h1>
    <p><a href="{{ $item->url() }}">{{ $item->item_name }}</a> · {{ $item->found_location }}</p>
    <form class="stack" method="post" enctype="multipart/form-data" action="{{ $claim->exists?route('claims.update',$claim):route('claims.store',$item) }}">
        @csrf
        @if($claim->exists) @method('PUT') @endif
        <div class="notice"><x-i name="lock-keyhole"/>Berikan ciri khusus atau foto bukti. Hanya kamu dan admin yang dapat melihat bukti ini.</div>
        <label>Ciri khusus atau bukti kepemilikan<textarea name="proof_description" class="form-control" rows="5" minlength="10" maxlength="2000" placeholder="Contoh: Ada bordir inisial di bagian dalam saku.">{{ old('proof_description',$claim->proof_description) }}</textarea></label>
        @include('shared.upload',['field'=>'proof_photo','label'=>'Foto bukti','existing'=>$claim->proof_photo])
        <div class="actions">
            <button class="btn btn-primary">{{ $claim->exists?'Simpan perubahan':'Kirim klaim' }}</button>
            <a class="btn btn-light" href="{{ $claim->exists?route('claims.show',$claim):$item->url() }}">Batal</a>
        </div>
    </form>
</section>
@endsection
