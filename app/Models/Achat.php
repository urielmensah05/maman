<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Achat extends Model
{ 
      //use HasFactory;

    protected $fillable = [
        'client_id',
        'produit_id',
        'quantite',
        'total',
        'prix_unitaire'
    ];
    public function client()
    {
        return $this->belongsTo(Client::class);
   
        }
         public function produit()
    {
        return $this->belongsTo(produit::class);
    }
     public function categorie()
    {
        return $this->hasMany(Categorie::class);
    }
}

    

