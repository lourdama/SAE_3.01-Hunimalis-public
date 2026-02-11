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
        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->id(); // ID unique du RDV

            // Clés étrangères (Liens vers les autres tables)
            $table->unsignedBigInteger('idpro');        // Le professionnel
            $table->unsignedBigInteger('idclient');     // Le client (User)
            $table->unsignedBigInteger('idprestation'); // Le service (Tonte, Lavage...)

            // Détails du RDV
            $table->dateTime('date_heure_debut');
            $table->dateTime('date_heure_fin');
            $table->string('statut')->default('confirmé'); // confirmé, annulé, terminé
            $table->string('nom_animal')->nullable();
            $table->text('remarques')->nullable();

            $table->timestamps();

            // Contraintes (Clés étrangères)
            // Adaptez 'users' si votre table clients porte un autre nom
            $table->foreign('idpro')->references('idpro')->on('professionnel')->onDelete('cascade');
            // $table->foreign('idclient')->references('id')->on('users')->onDelete('cascade'); 
            $table->foreign('idprestation')->references('idprestation')->on('prestation')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rendez_vous');
    }
};
