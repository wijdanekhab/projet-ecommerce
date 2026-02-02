<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Auth;

class payementController extends Controller
{
    public function index(){
           $paniers=DB::table('paniers')
                ->join('produits', 'paniers.produit_id', '=', 'produits.id')
                ->where('paniers.user_id',Auth::id())
                ->select('produits.*','paniers.id as panier_id','paniers.quantite')
                ->get();

         $total = DB::table('paniers')
        ->join('produits', 'paniers.produit_id', '=', 'produits.id')
        ->where('paniers.user_id',Auth::id())
        ->sum('produits.prix');

        return view('payement',['paniers'=>$paniers, 'total'=>$total]);
    }


    public function suprimer($id){
        $paniers=DB::table('paniers')->where('id',$id)
                                    ->where('user_id',Auth::id())
                                    ->delete();
        return back()->with('success', 'retirer aux panier !');
    }
    
}
