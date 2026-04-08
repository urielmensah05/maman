<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('visuels', function (Blueprint $table) {
            $table->id(); // identifiant unique
            $table->foreignId('produit_id')->constrained()->cascadeOnDelete(); 
            // référence à la table produits

            $table->string('nom'); // nom du visuel (ex : 'Photo principale')
            $table->string('url'); // chemin ou URL de l'image

            $table->timestamps(); // created_at et updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visuels');
    }
};
