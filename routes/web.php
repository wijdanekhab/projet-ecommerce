<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FavorisController;
use App\Http\Controllers\DetailsController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\payementController;
use App\Http\Controllers\ContactController;
use Illuminate\Http\Request;


Route::get('/',[ProductController::class,'index']);

 Route::get('/panier',[PanierController::class,'index'])->name('panier.index');

Route::post('/panier/ajouter/{id}',[PanierController::class,'ajouter'])->name('panier.ajouter');
Route::post('/panier/suprimer/{id}',[PanierController::class,'suprimer'])->name('panier.suprimer');
Route::post('/panier/increment/{id}',[PanierController::class,'increment'])->name('panier.increment');
Route::post('/panier/decrement/{id}',[PanierController::class,'decrement'])->name('panier.decrement');


Route::get('/search',[ProductController::class,'search'])->name('product.search');
Route::get('/details/{id}',[ProductController::class,'show'])->name('details');
Route::get('/filterCat',[ProductController::class,'filterCat'])->name('product.filterCat');



 Route::post('/details/increment/{id}', [DetailsController::class, 'increment'])->name('detail.increment');
 Route::post('/details/decrement/{id}', [DetailsController::class, 'decrement'])->name('detail.decrement');


Route::get('/register', [RegisterController::class, 'index'])->name('register.form');
Route::post('/register', [RegisterController::class, 'store'])->name('register');
Route::get('/login', [LoginController::class, 'index'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login');

Route::get('logout',[LoginController::class, 'logout'])->name('login.logout');


Route::post('/compte/password',[UserController::class,'change'])->name('change');
Route::post('/compte/info',[UserController::class,'changeInfo'])->name('changeInfo');
Route::get('/compte', [UserController::class,'editInfo'])->name('compte');

Route::post('upload',[UserController::class,'upload'])->name('upload');
Route::post('/compte/delete-img/',[UserController::class,'deleteImg'])->name('deleteImg');


Route::post('comment/{id}',[CommentController::class,'ajouter'])->name('comment.ajouter');

Route::get('shop',[ProductController::class,'affichage'])->name('shop.affichage');
Route::get('/shop/filter',[ProductController::class,'filter'])->name('product.filter');
Route::get('/shop/filterC',[ProductController::class,'filterC'])->name('product.filterC');

Route::get('/contact',function(){
    return view('contact');
})->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');





Route::get('/payment/intent', function () {
    \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

    $intent = \Stripe\PaymentIntent::create([
        'amount' => 5000,
        'currency' => 'mad',
    ]);
    return response()->json([
        'clientSecret' => $intent->client_secret
    ]);
})->name('payment.intent');

Route::get('/payment/success', function () {
    return view('successe');
})->name('payment.success');



Route::get('/payement',[payementController::class,'index'])->name('payement.index')->middleware('auth');
Route::post('/payement/suprimerAll',[payementController::class,'suprimerAll'])->name('payement.suprimerAll');







