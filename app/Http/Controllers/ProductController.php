<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Auth;
use App\Models\Produit;

class ProductController extends Controller
{
    public function index(){
        $produits=Db::table('produits')->paginate(5);
        return view('index',['produits'=>$produits]);
    }
    public function affichage(){
        $produits=DB::table('produits')->get();
        return view('shop',['produits'=>$produits]);
    }

     public function search(Request $request)
    {
        $query = $request->input('q');
        $produits = DB::table('produits')
            ->where('nom', 'LIKE', '%' . $query . '%')
            ->orWhere('description', 'LIKE', '%' . $query . '%')
            ->get();

        return view('search', compact('produits', 'query'));
    }

public function show($id)
{
    // $produits = DB::table('produits')->where('id', $id)->first();
    $produits = Produit::with('photos')->findOrFail($id);
    $quantite = session("quantite_produit_$id", 1);

    $similaires = DB::table('produits')
        ->where('categorie_id', $produits->categorie_id)
        ->where('id', '<>', $produits->id) 
        ->get();



             $paniers = null;
             if (Auth::check()) {
            $paniers = DB::table('paniers')
            ->where('produit_id', $id)
            ->where('user_id', Auth::id())
            ->first();
        }

        $comments=DB::table('commentaires')
        ->join('users','users.id','=','commentaires.user_id')
        ->where('commentaires.produit_id',$id)
        ->select('commentaires.*','users.name','users.image')
        ->get();


    return view('details', compact('produits', 'similaires','paniers','comments','quantite'));
}

    public function filter(Request $request){
         $filterPrice=DB::table('produits');
        if ($request->filled('filterPrice')) {
            $filterPrice->orderBy('prix', $request->filterPrice);
        }
        else{
            $filterPrice->orderBy('prix', $request->filterPrice);
        }
        $produits = $filterPrice->get();
        return view('shop', compact('produits'));

    }

    public function filterC(Request $request){
        $filterC=DB::table('produits');
        if($request->filled('filterC')){
            $filterC->where('categorie_id',$request->filterC);
        }
        $produits=$filterC->get();
        return view('shop',compact('produits'));
    }


  public function filterCat(Request $request){
        $filterCat=DB::table('produits');
        if($request->filled('filterCat')){
            $filterCat->where('categorie_id',$request->filterCat);
        }
        $produits=$filterCat->get();
        return view('categories',compact('produits'));
    }

}
