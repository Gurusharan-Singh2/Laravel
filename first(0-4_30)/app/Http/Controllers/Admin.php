<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Admin extends Controller
{
    public $name=['Guru','Ankit','Aman'];
    
   function getUser(){
    return view('admin.login',['name'=>$this->name]);
   }

}
