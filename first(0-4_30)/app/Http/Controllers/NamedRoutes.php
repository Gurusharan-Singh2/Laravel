<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NamedRoutes extends Controller
{
   public function show(){
        // return redirect()->to('/name_routes/home');
        return to_route('/hm');
    }
}
