<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class FavorisController extends Controller
{
    public function index() {
    $favoris = DB::table('favoris')
                ->join('produits', 'favoris.produit_id', '=', 'produits.id')
                ->select('produits.*')
                ->get();

    return view('favoris', ['produits' => $favoris]);
    }

    public function ajouter($id){
        $favoris=DB::table('favoris')->insert([
            'produit_id'=> $id,
        ]);
            return back()->with('success', 'Ajouté aux favoris !');
    }

    public function suprimer($id){
        $favoris=DB::table('favoris')->where('produit_id',$id)
                                    ->where('user_ud',$id)
                                    ->delete();
        return back()->with('success', 'retirer aux favoris !');
    }




}


