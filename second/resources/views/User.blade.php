<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
  </head>
  <body class="p-4">
    <h1 class="text-3xl font-bold text-red-500 underline">
      Users
    </h1>
    <div class="grid grid-cols-4">
     @foreach ($users as $user )
    <div class="bg-gray-800 my-5 text-white w-fit p-4 h-16">
    <h3>Name : {{ $user->name }}</h3>
    <h3>Email: {{ $user->email }}</h3>
    </div>
    @endforeach
    </div>
   

    
  </body>
</html>