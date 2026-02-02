<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class ContactController extends Controller
{
    public function store(Request $request){
        $request->validate([
            'name'=>'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ]);
        Message::create($request->all());
        return back()->with('success','message sent successfuly');
    }
}
