<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class client extends Model
{
   //  use HasFactory;

      protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'adresse',
        'ville',
        'pays',
    ];
    public function commandes()
    {
        return $this->hasMany(Commande::class, 'client_id');
    }

    public function achats()
    {
        return $this->hasMany(achats::class, 'client_id');
    }
}
