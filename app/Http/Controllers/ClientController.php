<?php

namespace App\Http\Controllers;
use App\Models\client;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class clientController extends Controller
{
    //
    public function list_clients()
    {
         $list_clients=client::get();
        return $list_clients;
    }
    public function create_clients(Request $request)
    {
        $data=$request->all();
        $Vemail=$data['email'];
        $Vnom=$data['nom'];
        $Vprenom=$data['prenom'];
        $Vtelephone=$data['telephone'];
        $Vadresse=$data['adresse'];
        $Vville=$data['ville'];
        $Vpays=$data['pays'];
        $clients=new Client();
        $clients->nom=$Vnom;
        $clients->prenom=$Vprenom;
        $clients->email=$Vemail;
        $clients->telephone=$Vtelephone;
        $clients->adresse=$Vadresse;
        $clients->adresse=$Vville;
        $clients->adresse=$Vpays;
        $clients->save();
        return $clients;
     


        
       // dd($data);

    }
public function listClients()
{
    $clients = Client::with('achats')->get();

    return response()->json($clients);
}
}