@if($paginator->hasPages())
<nav aria-label="Halaman" class="d-flex justify-content-center align-items-center gap-3 my-4">
    @if(!$paginator->onFirstPage())<a class="btn btn-light" href="{{ $paginator->previousPageUrl() }}">Sebelumnya</a>@endif
    <span>{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
    @if($paginator->hasMorePages())<a class="btn btn-light" href="{{ $paginator->nextPageUrl() }}">Berikutnya</a>@endif
</nav>
@endif
