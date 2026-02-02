<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use DB;

class LoginController extends Controller
{
    public function index(){
        return view('auth.login');
    }

    public function login(Request $request){
        $infos=$request->validate([
             'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($infos, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }
        return back()->with('error', 'les infos sont incorrects.');
    }

    public function logout(){
        Session::flush();
        Auth::logout();
        return redirect('login');
    }
}
