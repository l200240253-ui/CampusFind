@php($isAdmin=auth()->user()->isAdmin())
<nav class="page-nav" aria-label="Menu akun">
    @foreach([
        ['dashboard','layout-dashboard','Dashboard'],
        ['claims','shield-check',$isAdmin?'Verifikasi klaim':'Klaim saya'],
        ['history','history','Riwayat'],
        ...($isAdmin?[['categories','tag','Kategori'],['users','users','Pengguna']]:[]),
    ] as [$name,$icon,$label])
        <a class="{{ request()->routeIs($name,$name.'.*')?'active':'' }}" href="{{ route(in_array($name,['dashboard','history'])?$name:$name.'.index') }}"><x-i :name="$icon" size="17"/>{{ $label }}</a>
    @endforeach
</nav>
