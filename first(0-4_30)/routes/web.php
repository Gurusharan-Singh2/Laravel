<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User;
use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\NamedRoutes;
use App\Http\Controllers\Prefix;
use App\Http\Controllers\Group_by_Controller;
use App\Http\Controllers\FormController;
use App\Http\Middleware\RouteMiddleware;
use App\Http\Middleware\CountryCheckMiddleware;

// Route::get('/', function () {
//     return view('Home');
// });
// Route::view('/about','About');
// parametrized routing
// Route::get('/welcome/{name}',function($name){
//   return view('welcome',['name'=>$name]);
// });
// redirecting
// Route::redirect('/about','/');



// using controller
// Route::get('/about',[User::class,'getUser']);
// Route::get('/id',[User::class,'getUserId']);
// Route::get('/getUserName/{name}',[User::class,'getUserName']);
// Route::get('/ui',[User::class,'getUi']);
// Route::get('/ui/{name}',[User::class,'getUiName']);
// Route::get('/admin',[User::class,'getAdmin']);





// Route::get('/admin/login',[Admin::class,'getUser']);

// // check if view exist or not 

// Route::get('/', function () {
//     if(View::exists('Home')){
//         return view('Home');
//     }
 
// });



// form handling

Route::view('/form','form.form');
Route::post('/formSubmit',[FormController::class,'addUser']);


//  Url Generations

Route::view('/url','url_generations.url');
Route::view('/url/home','url_generations.home');
Route::view('/url/{name}','url_generations.url');

// named Routes
Route::view('/name_routes/home','named_routes.home')->name('/hm');
Route::get('/home',[NamedRoutes::class,'show']);

// Routes Grouping

// Method  1 using Prefix
Route::prefix('prefix')->group(function(){
  Route::view('/home','prefix.home');
  Route::get('/show',[Prefix::class,'show']);
  Route::get('/add',[Prefix::class,'add']);

});


// Method 2 using controller
Route::controller(Group_by_Controller::class)->group(function(){
  Route::get('controller_group/show','show');
  Route::get('controller_group/add','add');
  Route::get('controller_group/delete','delete');
  Route::get('controller_group/about/{name}','about');
});


// Middleware using Route
// Route::view('/','home')->middleware(RouteMiddleware::class); // for  single middleware



Route::view('/','home')->middleware([RouteMiddleware::class,CountryCheckMiddleware::class]); // for  multiple middleware