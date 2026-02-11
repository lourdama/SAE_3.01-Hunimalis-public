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
        // 1. Table des COMMANDES (Le ticket de caisse global)
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idclient'); // Qui achète ?

            $table->string('numero_commande')->unique(); // Ex: CMD-2025-001
            $table->decimal('prix_total', 10, 2);
            $table->string('statut_paiement')->default('en_attente'); // en_attente, payé
            $table->string('stripe_session_id')->nullable(); // Pour le paiement sécurisé

            $table->timestamps();
        });

        // 2. Table LIGNE_COMMANDES (Le détail du panier)
        Schema::create('ligne_commandes', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('commande_id');
            $table->unsignedBigInteger('idproduit');

            $table->integer('quantite');
            $table->decimal('prix_unitaire_ttc', 10, 2); // Prix figé au moment de l'achat

            $table->timestamps();

            // Liens
            $table->foreign('commande_id')->references('id')->on('commandes')->onDelete('cascade');
            $table->foreign('idproduit')->references('idproduit')->on('produit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes_tables');
    }
};
