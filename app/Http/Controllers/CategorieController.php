<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categorie;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
class CategorieController extends Controller
{
     public function list_categories()
    {   
        $list_categorie=Categorie::get();
        return $list_categorie;
    }
    public function create_categories(Request $request)
    {
       // Validation des données
       $validator = Validator::make($request->all(), [
        'nom' => 'required|string|max:255',
        'description' => 'required|string',
        'statut' => 'required|integer|in:0,1'
    ], [
        'nom.required' => 'Le nom est obligatoire.',
        'description.required' => 'La description esst obligatoire.',
        'statut.required' => 'Le statut est obligatoire.',
        'statut.integer' => 'Le statut doit être un nombre.',
        'statut.integer' => 'Le statut doit être 0 (inactif) ou 1 (actif).'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'statut' => false,
            'errors' => $validator->errors()
        ], 422);
    }
        // $categorie->nom=$Vnom;
        // $categorie->description=$Vdescription;
        // $categorie->statut=$statut;

        $categorie=new categorie();
        
          $categorie->nom = $request->nom;
        $categorie->description = $request->description;
        $categorie->statut = $request->statut;
        $categorie->slug = Str::slug($request->nom);

        

        $categorie->save();
        return $categorie;





    //dd($data);

}
}