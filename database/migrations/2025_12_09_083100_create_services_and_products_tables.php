<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    // 1. Table des PRESTATIONS (Services pour le RDV)
    Schema::create('prestations', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('professionnel_id'); 
        
        $table->string('nom');           // ex: "Tonte complète"
        $table->text('description')->nullable(); // ex: "Lavage, séchage et tonte..."
        $table->decimal('prix', 8, 2);   // ex: 45.00
        $table->integer('duree_minutes')->default(60); // IMPORTANT pour l'agenda (ex: 60 min)
        
        $table->timestamps();

        // Lien avec la table professionnel (Attention: vérifiez si votre clé est 'id' ou 'idpro')
        $table->foreign('professionnel_id')->references('idpro')->on('professionnel')->onDelete('cascade');
    });

    // 2. Table des PRODUITS (Pour la boutique en ligne)
    Schema::create('produits', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('professionnel_id');
        
        $table->string('nom');           // ex: "Shampoing poil long"
        $table->text('description')->nullable();
        $table->decimal('prix', 8, 2);
        $table->integer('stock')->default(0); // Gestion du stock
        $table->string('image')->nullable();  // Chemin de l'image
        
        $table->timestamps();
        
        $table->foreign('professionnel_id')->references('idpro')->on('professionnel')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services_and_products_tables');
    }
};
