<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Auth;

class DetailsController extends Controller
{
    // public function index($id){
    //     $produits = DB::table('produits')->where('id', $id)->first();
    //     $paniers=DB::table('paniers')
    //     ->where('produit_id',$id)
    //     ->where('user_id',Auth::id())
    //     ->first();
    //     return view('details', ['produits' => $produits,'paniers'=>$paniers]);
    // }


public function increment($id)
{
    $qte = session("quantite_produit_$id", 1);
    $qte++;

    session(["quantite_produit_$id" => $qte]);

    return redirect()->route('details', $id);
}

public function decrement($id)
{
    $qte = session("quantite_produit_$id", 1);
    if ($qte > 1) {
        $qte--;
    }

    session(["quantite_produit_$id" => $qte]);

    return redirect()->route('details', $id);
}


}
