<?php

namespace App\Http\Controllers;
use App\Models\Produit;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    //
    public function list_Produits()
    {
        $list_produit=Produit::get();
        return $list_produit;
    }
    public function create_produits(Request $request)
    {
        $data=$request->all();
        $Vnom=$data['nom'];
        $Vdescription=$data['description'];
        $Vprix=$data['prix'];
        $Vcategories_id=$data['categories_id'];
        $produit=new Produit();
        $produit->nom=$Vnom;
        $produit->description=$Vdescription;
        $produit->prix=$Vprix;
        $produit->categories_id=$Vcategories_id;
        $produit->save();
        return $produit;
        //dd($data);

    }
}
