<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use Auth;

class PanierController extends Controller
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

        return view('paniers',['paniers'=>$paniers, 'total'=>$total]);
        }


public function ajouter(Request $request, $id){
        $paniers=DB::table('paniers')->insert([
            'produit_id'=>$id,
            'quantite' => $request->quantite ?? 1,
            'user_id'=>Auth::id(),
        ]);
        return back()->with('success', 'Ajouté aux panier !');
    }



    public function suprimer($id){
        $paniers=DB::table('paniers')->where('id',$id)
                                    ->where('user_id',Auth::id())
                                    ->delete();
        return back()->with('success', 'retirer aux panier !');
    }


    public function increment($id){
        $paniers=DB::table('paniers')->where('produit_id',$id)
        ->where('user_id',Auth::id())
        ->first();
        if($paniers){
            DB::table('paniers')->where('produit_id',$id)
            ->where('user_id',Auth::id())
            ->update([
                'quantite'=>$paniers->quantite+1
            ]);
        }
        return redirect('/panier');
    }

    public function decrement($id){
        $paniers=DB::table('paniers')->where('produit_id',$id)
        ->where('user_id',Auth::id())
        ->first();
        if($paniers){
            DB::table('paniers')->where('produit_id',$id)
            ->where('user_id',Auth::id())
            ->update([
                'quantite'=>$paniers->quantite-1
            ]);
        }
        return redirect('/panier');
    }
    
}
