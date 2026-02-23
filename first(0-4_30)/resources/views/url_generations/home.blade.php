

<h2>This this home</h2>

<a href="{{ URL::to('url') }}">URL</a>

@php 
$x=random_int(10,100) 
@endphp


{{-- Url with params --}}
<a href="{{ url('/'.$x) }}" class="text-blue-500 underline">
    {{ $x }}
</a>

