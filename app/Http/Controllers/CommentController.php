<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Auth;

class CommentController extends Controller
{
     public function ajouter(Request $request,$id){
         $cmt=$request['text'];
         $comments=DB::table('commentaires')
         ->insert([
            'produit_id'=>$id,
            'user_id'=>Auth::id(),
            'contenu'=>$request->text,
            'note'=>$request->note,
         ]);
         return back()->with('success','commentaire ajouté avec succés');
        
     }

    
}
