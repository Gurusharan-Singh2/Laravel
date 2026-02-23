<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Student;

class DbQueryBuilder extends Controller
{
    //
    function getusingDB(){
        // $result=DB::table('students')->get();
        // $result=DB::table('students')->where('id','1')->get();
        // $result=DB::table('students')->first();
        // $result=DB::table('students')->insert([
        //     'name'=>'Bamb',
        //     'email'=>'Bamb1234@gmail.com',
        //     'phone'=>'9532070158'
        // ]);
        // $result=DB::table('students')->where('id','1')->update([
        //     'name'=>'Gurusharan',
        // ]);
        $result=DB::table('students')->where('id','1')->delete();

        return $result;
    }
    function getUsingElequentModel(){

    // both are same
    // get all data
    // $student=Student::get();
    // $student=Student::all();

    // find by id
    // $student=Student::where('id','2')->get();
    // $student=Student::find(2);

    // insert
    // $student=Student::insert([
    //     'name'=>'Sid',
    //     'email'=>'sid1234@gmail.com',
    //     'phone'=>'9336387133'
    // ]);
    $student=Student::where('id','4')->update([
        'name'=>'Sidharth'
    ]);

    return $student;
    }
}
