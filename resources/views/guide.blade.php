@extends('layout')
@section('title','Panduan')
@section('body')
<section class="narrow stack">
    <h1>Panduan CampusFind</h1>
    <div class="panel">
        <h2>Kehilangan barang?</h2>
        <p>Cari nama atau ciri barang di <a href="{{ route('home',['status'=>'Ditemukan']) }}#daftar">daftar temuan</a>. Gunakan filter lokasi dan tanggal untuk mempersempit hasil.</p>
        <p>Jika belum ada yang cocok, <a href="{{ route('items.create','hilang') }}">buat laporan kehilangan</a>. Setelah menerima kembali barang, buka laporan di dashboard dan pilih <strong>Barang sudah kembali</strong>.</p>
    </div>
    <div class="panel">
        <h2>Menemukan barang?</h2>
        <p>Amankan barang dan catat tempat penyimpanannya. Buka <a href="{{ route('items.create','temuan') }}">formulir temuan</a>. Cantumkan lokasi penemuan, tanggal, dan ciri umum. Hindari foto yang menunjukkan nomor identitas lengkap.</p>
        <p>Sisakan satu ciri khusus agar petugas dapat memeriksa bukti kepemilikan.</p>
    </div>
    <div class="panel">
        <h2>Bagaimana cara mengajukan klaim?</h2>
        <p>Masuk sebagai mahasiswa, buka barang temuan, lalu pilih <strong>Ajukan klaim</strong>. Jelaskan tanda khusus atau unggah foto milikmu. Pantau keputusan di <a href="{{ route('claims.index') }}">Klaim saya</a>.</p>
        <p>Admin dapat menghubungimu melalui nomor HP di akunmu. Setelah verifikasi dan serah terima, admin menyetujui klaim. Jika ditolak, baca catatan admin dan lengkapi bukti selama barang masih tersedia.</p>
    </div>
    <div class="actions"><a class="btn btn-primary" href="{{ route('report') }}">Buat laporan</a><a class="btn btn-light" href="{{ route('home') }}">Cari barang</a></div>
</section>
@endsection
