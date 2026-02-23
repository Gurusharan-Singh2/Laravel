<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
  </head>
  <body>
  
<h1 class="text-red-500">Url Generation</h1>
{{-- for current url --}}

{{-- method 1 --}}
{{-- <h5>Without Query Parameters :{{ URL::current() }}</h5>
<h5>With Query Parameters :{{ URL::full() }}</h5> --}}

{{-- method 2 --}}

<h5>Without Query Parameters :{{ url()->current() }}</h5>
<h5>With Query Parameters :{{ url()->full() }}</h5>

{{-- for last url --}}

<h5>Last URL: {{ url()->previous() }}</h5>

{{-- URL Generation --}}
<a href="{{ URL::to('url/home') }}" class="text-blue-500 underline">Home</a>


{{-- Url with params --}}

{{ $x=random_int(10,100) }}
<a href="{{ url('url/'.$x) }}" class="text-blue-500 underline">
    {{ $x }}
</a>
  
  </body>
