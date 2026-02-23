<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Prefix extends Controller
{
    public function show(){
        return 'This is show function in prefix';
    }
    public function add(){
        return 'This is add function in prefix';
    }
}
