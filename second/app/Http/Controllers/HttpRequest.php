<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HttpRequest extends Controller
{
    function get(Request $request){
        // return $request->UserName;
        // return $request->input();
        // return $request->method();
        // return $request->url();
        // return $request->host();
        return $request->path();
    }
}
