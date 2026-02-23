<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Session extends Controller
{
      function get(Request $request){
        
        $request->session()->put('user',$request->input());
        return redirect('/profile');
    }
      function logout(Request $request){
        
        $request->session()->remove('user');
        return redirect('/user');
    }
}
