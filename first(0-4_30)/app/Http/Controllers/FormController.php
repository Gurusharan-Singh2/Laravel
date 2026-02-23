<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    

function addUser(Request $request){

$request->validate([
  'email'=>'required | email ',
  'name'=>'required | min:3 | max:10 | UpperCase',
  'password'=>'required | min:3',
  'skills'=>'required'
],[
  // custom messages
  'email.required'=>'User Email not submitted to empty!!!',
  'name.min'=>'Use name has atlwast three characters!!!',

]);
 
return $request;
}
}
