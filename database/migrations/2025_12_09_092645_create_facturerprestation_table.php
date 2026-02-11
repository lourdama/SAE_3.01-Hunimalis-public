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
        // On vérifie si la table existe déjà pour éviter un crash
        if (!Schema::hasTable('facturerprestation')) {
            Schema::create('facturerprestation', function (Blueprint $table) {
                // Clés étrangères
                $table->integer('idprestation'); // integer simple car int4 dans ton SQL
                $table->integer('numfacture');
                
                // Clé primaire composée (comme dans ton create.sql)
                $table->primary(['idprestation', 'numfacture']);

                // (Optionnel mais recommandé) Contraintes de clés étrangères
                // $table->foreign('idprestation')->references('idprestation')->on('prestation');
                // $table->foreign('numfacture')->references('numfacture')->on('facture');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('facturerprestation');
    }
};
