<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;
use DB;

class RegisterController extends Controller
{
    public function index(){
        $countries = include app_path('Helpers/countries.php');
        return view('auth.register',compact('countries'));
    }
    public function store(Request $request){
       $row = DB::table('users')->where('email', $request->email)->first();

        if(empty($row) == true)
        {
            DB::table('users')->insert([
                'name' => $request->name,
                'age'=>$request->age,
                'phone'=>$request->numero,
                'pays'=>$request->countrie,
                'email' => $request->email,
                'password' =>  Hash::make($request->password),
                'image'=> null

            ]);
            return redirect('/login');
    }
    else
            echo 'Already exists';

}




}