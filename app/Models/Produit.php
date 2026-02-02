<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $table='produits';
    protected $fillable = ['nom','prix','stock','categorie_id','image','description','ancien_prix',];

    public function photos(){
        return  $this->hasMany(Photo::class);
    }
}
