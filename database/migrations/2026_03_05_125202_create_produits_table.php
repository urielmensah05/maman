<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id(); // identifiant unique
            $table->string('nom'); // nom du produit
            $table->text('description')->nullable(); // description optionnelle
            $table->decimal('prix', 10, 2); // prix du produit
            $table->foreignId('categories_id')->constrained()->cascadeOnDelete(); // référence à la catégorie
            $table->timestamps(); // created_at et updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
