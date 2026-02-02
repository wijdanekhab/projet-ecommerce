<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $table='photos';
    protected $fillable = ['photo','produit_id'];
    
    public function produit(){
        return $this->belongsTo(Produit::class);
    }
}
