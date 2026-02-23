<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Group_by_Controller extends Controller
{
    public function show(){
        return 'This is show function of Group by controller';
    }
    public function add(){
        return 'This is add function of Group by controller';
    }
    public function delete(){
        return 'This is delete  function of Group by controller';
    }
    public function about($name){
        return 'This is delete  about page where name is '.$name;
    }
}
