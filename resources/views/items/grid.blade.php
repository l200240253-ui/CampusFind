@if($items->count())
<div class="item-grid">
    @foreach($items as $row)
        <a class="item-card" href="{{ route('items.show',[$row->kind,$row->id]) }}">
            <div class="item-img">
                <x-photo :path="$row->photo" :name="$row->item_name" :kind="$row->kind" :id="$row->id"/>
                <x-status :value="$row->status"/>
            </div>
            <div class="item-info">
                <h3>{{ $row->item_name }}</h3>
                <span><x-i name="map-pin" size="16"/>{{ $row->location }}</span>
                <span><x-i name="calendar-days" size="16"/>{{ \Illuminate\Support\Carbon::parse($row->event_date)->translatedFormat('j F Y') }}</span>
            </div>
        </a>
    @endforeach
</div>
{{ $items->fragment('daftar')->links('shared.pager') }}
@else
<div class="empty"><x-i name="search-x" size="38"/>
    @if(request()->routeIs('home') && request()->anyFilled(['q','location','date','category','status']))
        <h3>Barang tidak ditemukan</h3><p>Coba kata kunci lain atau hapus filter pencarian.</p><a href="{{ route('home') }}#daftar">Lihat semua barang</a>
    @else
        <h3>Belum ada laporan</h3><a href="{{ route('report') }}" class="btn btn-primary">Buat laporan</a>
    @endif
</div>
@endif
