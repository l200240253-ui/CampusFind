<div class="actions flex-nowrap">
    <a class="btn btn-light small-btn" href="{{ route($name.'.edit',$entry) }}">Ubah</a>
    @if($name!=='users'||$entry->id!==auth()->id())
    <form method="post" action="{{ route($name.'.destroy',$entry) }}" data-confirm="Hapus data ini?">@csrf @method('DELETE')<button class="btn btn-outline-danger small-btn">Hapus</button></form>
    @endif
</div>
