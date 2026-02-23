<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
  </head>
  <body>
  

  <div class=" bg-black text-white h-screen w-screen flex justify-center items-center">
   <form action="formSubmit" method="post" class="p-10 w-125 bg-gray-800 flex flex-col gap-5 rounded-xl">
   @csrf
   <div class="w-full flex flex-col  gap-4">
   <label for="name">Name </label>
  <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter your name" class="bg-gray-300 text-gray-800 w-full p-2 {{ $errors->first('name') ? "border border-red-500" : '' }}">
  <span class="text-red-500">@error('name') {{ $message }}
  @enderror</span>
   </div>
   <div class="w-full flex flex-col  gap-4">
   <label for="email">Email </label>
  <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" class="bg-gray-300 text-gray-800 p-2">
   <span class="text-red-500">@error('email') {{ $message }}
  @enderror</span>
   </div>
   <div class="w-full flex flex-col  gap-4">
   <label for="password">Password </label>
  <input type="password" name="password" placeholder="Enter your password" class="bg-gray-300 text-gray-800 p-2">
    <span class="text-red-500">@error('password') {{ $message }}
  @enderror</span>
   </div>
   <div class="w-full flex flex-col  gap-4">
   <label for="skills">Skills </label>
  <div class="flex gap-2"><input type="checkbox" name="skills[]" id="skill1" value="php">
  <label for="skill1">PHP</label>
  <input type="checkbox" name="skills[]" id="skill2" value="javascript">
  <label for="skill2">JavaScript</label></div>
    <span class="text-red-500">@error('skills') {{ $message }}
  @enderror</span>
   </div>
  

  <button class="bg-green-500 text-white p-2 rounded-xl">Submit</button>
</form>

  </div>


  
  </body>
