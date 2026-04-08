<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
     use HasFactory;

    protected $fillable = [
       'client_id',
        'total',
        'statut',
        'mode_paiement',
        'date_commande',
        ];
public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }
    public function produits()
    {
        return $this->belongsToMany(
            Produit::class,
            'commande_produit'
        )->withPivot('quantite', 'prix')
         ->withTimestamps();
    }



}
