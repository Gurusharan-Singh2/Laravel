<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
  </head>
  <body>
    <div>
  
@include('_components.navbar')
  <h1>This is Login Page for Admin</h1>
  @foreach ($name as $n)
        @if ($n=='Guru')
        <h1>Satshri  Akaal {{ $n }}</h1>
        @elseif ($n=='Ankit')
         <h1>Jai Shri Ram {{ $n }}</h1>
        @else
        <h1>Yess {{ $n }}</h1>
        
        @endif
        
  @endforeach

  <x-toast msg="success"/>
  <x-toast msg="warning"/>
</div>
  </body>
</html>


