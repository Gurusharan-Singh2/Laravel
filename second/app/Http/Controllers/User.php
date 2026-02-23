<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Db;
use Illuminate\Http\Request;

class User extends Controller
{
    function getUser(){
        $users= Db::select("select id,name,email from users ");
        return view('User',['users'=>$users]);
    }
}
