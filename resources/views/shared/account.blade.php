<a class="dropdown-item" href="{{ route('dashboard') }}"><x-i name="layout-dashboard"/> Dashboard</a>
<a class="dropdown-item" href="{{ route('claims.index') }}"><x-i name="shield-check"/> {{ auth()->user()->isAdmin()?'Verifikasi klaim':'Klaim saya' }}</a>
<a class="dropdown-item" href="{{ route('history') }}"><x-i name="history"/> Riwayat</a>
@if(auth()->user()->isAdmin())
<a class="dropdown-item" href="{{ route('categories.index') }}"><x-i name="tag"/> Kategori</a>
<a class="dropdown-item" href="{{ route('users.index') }}"><x-i name="users"/> Pengguna</a>
@endif
<div class="dropdown-divider"></div>
<form method="post" action="{{ route('logout') }}">@csrf<button class="dropdown-item text-danger"><x-i name="log-out"/> Keluar</button></form>
