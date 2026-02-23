<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FileUpload extends Controller
{
   public function upload(Request $request)
{ 

    // 👇 store in PUBLIC disk
    $path = $request->file('file')->store('AllFile','public');

    return view('fileShow',['path'=>$path]);
}
}
