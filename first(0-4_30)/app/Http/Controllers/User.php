<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class User extends Controller
{
    
function getUser(){
    return 'Hllo Baby';
}
function getUserId(){
    return '1';
}
function getUserName($name){
    return "Hllo dear ".$name;
}
function getUi(){
    return view('Ui');
}
function getUiName($name){
    return view('UiName',['name'=>$name]);
}
function getAdmin(){
    return view('admin.home');
}
}
