<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\AchatController;
use App\Http\Controllers\CategorieController;







    

        
    Route::get('/list-users', [UserController::class,'list_users']);
    Route::post('/create-users', [UserController::class,'create_users']);
    Route::get('/list-clients', [ClientController::class,'list_clients']);
    Route::post('/create-clients', [ClientController::class,'create_clients']);
    Route::get('/list-produits', [ProduitController::class,'list_produits']);
    Route::post('/create-produits', [ProduitController::class,'create_produits']);
    Route::get('/list-achats', [AchatController::class,'list_achats']);
    Route::post('/create-achats', [AchatController::class,'create_achats']);
     Route::get('/list-achats-clients/{id}', [AchatController::class,'listAchatClient']);
     Route::get('/list-categories', [CategorieController::class,'list_categories']);
     Route::post('/create-categories', [CategorieController::class,'create_categories']);
     Route::post('/login', [UserController::class, 'login']);
        Route::post('/update-photo/{id}', [UserController::class, 'updatePhoto']);






