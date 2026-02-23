<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RouteMethods extends Controller
{
  function get(){
    echo 'Hloo';
  }
  function post(Request $request){
    return $request;
  }
  function put(Request $request){
    return $request;
  }
  function delete(Request $request){
    return $request;
  }
  function any(Request $request){
    return $request;
  }
  function group1(Request $request){
    echo 'This is group 1';
    return $request;
  }
  function group2(Request $request){
    echo 'This is group 2';
    return $request;
  }
}
