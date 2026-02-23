<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HttpClient extends Controller
{
   function Hello(){
    $response=Http::get('https://dummyjson.com/products');
    return json_decode($response);
   }
}
