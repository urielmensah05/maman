<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    //  use HasFactory;
    
      protected $fillable = [
        'nom',
        'description',
        'prix',
        'categories_id',
    ];
    public function visuels()
    {
        return $this->hasMany(Visuel::class);
    }
     public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }
     public function Achat()
    {
        return $this->hasMany(Produit::class);
    }
} 
 