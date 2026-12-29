@props(['path','name','kind','id'])
@if($path)
<img src="{{ str_starts_with($path,'demo/')?asset('assets/'.$path):route('items.photo',[$kind,$id]) }}" alt="{{ $name }}" loading="lazy">
@else
<div class="no-photo"><x-i name="package-open" size="46"/><span>Tanpa foto</span></div>
@endif
