<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Hash;
use DB;
use Storage;
class UserController extends Controller
{
        public function change(Request $request){
        $request->validate([
            'anc_password' => 'required',
            'nov_password' => 'required|confirmed', 
        ]);

        if(!Hash::check($request->anc_password, Auth::user()->password)){
            return back()->withErrors(['anc_password' => 'Mot de passe incorrect']);
        }
        Auth::user()->update([
            'password' => Hash::make($request->nov_password),
        ]);

        return back()->with('password_success','mot de passe changé avec succès');

    }
    public function changeInfo(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required',
            'age'=>'required',
            'numero'=>'required',
        ]);

        DB::table('users')
        ->where('id',Auth::id())
        ->update([
            'name'=>$request->name,
            'email'=>$request->email,
            'age'=>$request->age,
            'numero'=>$request->numero,
            'countrie'=>$request->countrie,
        ]);
     
        return back()->with('info_success','les infos changé avec succés');

    }

    public function upload(Request $request){
        $request->validate([
            'image' => 'required',
        ]);
        $path = $request->file('image')->store('photos', 'public');

            $user = Auth::user();
            $user->image = $path;
            $user->save();
            return redirect()->route('compte');
            }


        public function editInfo(){
        $countries = include app_path('Helpers/countries.php');
        return view('auth.compte',['countries'=>$countries,'user'=>Auth::user()]);
    }   

    public function deleteImg(){
        $user=Auth::user();
        if($user->image){
            if (Storage::disk('public')->exists($user->image)) {
            Storage::disk('public')->delete($user->image);
            }
            
            DB::table('users')->where('id',$user->id)
            ->update(['image'=>null]);

        }
        return back()->with('success','image suprimer');
    }

}
