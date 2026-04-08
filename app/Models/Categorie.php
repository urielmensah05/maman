<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    // use HasFactory;

      protected $fillable = [
        'nom',
        'description',
        'slug',
        'statut'
    ];

public function produits()
{
        return $this->hasMany(Produit::class);
}
public function categorie()
{
        return $this->belongsTo(categorie::class);
}

}
