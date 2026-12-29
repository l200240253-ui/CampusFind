@props(['name','size'=>19])
<svg aria-hidden="true" width="{{ $size }}" height="{{ $size }}" class="icon"><use href="{{ asset('assets/icons.svg') }}#{{ $name }}"/></svg>
