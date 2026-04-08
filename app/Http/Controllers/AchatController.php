<?php

namespace App\Http\Controllers;

use App\Models\Achat;
use Illuminate\Http\Request;

class AchatController extends Controller
{
    // afficher tous les achats
    public function list_achats()
    {
        $list_Achats = Achat::with(['client','produit','produit.categorie'])->get();
        return $list_Achats;

       
    }


    //liste des achats relatif au client

    public function listAchatClient($client_id)
    {
        $list_achat_client = Achat::where('client_id', $client_id)->get();
        return $list_achat_client;
    }

    // enregistrer un achat
    public function create_achats(Request $request)
    {
        $data = $request->all();

        $Vclient_id = $data['client_id'];
        $Vproduit_id = $data['produit_id'];
        $Vquantite = $data['quantite'];
        $Vprix_unitaire = $data['prix_unitaire'];
        $Vtotal = $data['total'];

        $achats = new Achat();

        $achats->client_id = $Vclient_id;
        $achats->produit_id = $Vproduit_id;
        $achats->quantite = $Vquantite;
        $achats->prix_unitaire = $Vprix_unitaire;
        $achats->total = $Vtotal;

        $achats->save();

        return $achats;
    }
}