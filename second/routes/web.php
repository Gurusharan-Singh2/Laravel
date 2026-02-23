<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\HttpClient;
use App\Http\Controllers\DbQueryBuilder;
use App\Http\Controllers\RouteMethods;
// use App\Http\Controllers\HttpRequest;
// use App\Http\Controllers\Session;
use App\Http\Controllers\FileUpload;

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('users',[User::class,'getUser'] );
// Route::get('students',[StudentController::class,'getData'] );
// Route::get('client',[HttpClient::class,'Hello'] );
// Route::get('query',[DbQueryBuilder::class,'getusingDB'] );
// Route::get('query_m',[DbQueryBuilder::class,'getUsingElequentModel'] );

// RouteMethods

// Route::get('get',[RouteMethods::class,'get']);
// Route::view('view','route');
// Route::post('post',[RouteMethods::class,'post']);
// Route::put('put',[RouteMethods::class,'put']);
// Route::delete('delete',[RouteMethods::class,'delete']);

// Route::any('any',[RouteMethods::class,'any']);

// Route::match(['post','get'],'/user',[RouteMethods::class,'group1']);
// Route::match(['put','delete'],'/user',[RouteMethods::class,'group2']);



// HTTP REQUEST Client

// Route::view('user','httpRequest');
// Route::post('user',[HttpRequest::class,'get']);

// Session

// Route::view('user','Session');
// Route::post('session',[Session::class,'get']);
// Route::view('profile','Profile');
// Route::get('logout',[Session::class,'logout']);

// File Uploads

Route::view('/file','fileUpload');
Route::post('/upload',[FileUpload::class,'upload']);




