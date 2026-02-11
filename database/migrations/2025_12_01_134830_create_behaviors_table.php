<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. La table des comportements (ex: "Mordeur", "Joueur")
        Schema::create('behaviors', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Le nom (ex: Agressif)
            $table->string('color')->default('danger'); // Pour l'affichage (danger = rouge, success = vert, etc.)
            $table->text('description')->nullable(); // Une petite description optionnelle
            $table->timestamps();
        });

        // 2. La table pivot (Lien entre Animal et Behavior)
        Schema::create('animal_behavior', function (Blueprint $table) {
            $table->id();

            // Clé étrangère vers ANIMAL (Attention à ton idanimal spécifique)
            $table->unsignedBigInteger('animal_id');
            $table->foreign('animal_id')
                  ->references('idanimal')
                  ->on('animal')
                  ->onDelete('cascade');

            // Clé étrangère vers BEHAVIOR
            $table->foreignId('behavior_id')
                  ->constrained('behaviors')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('animal_behavior');
        Schema::dropIfExists('behaviors');
    }
};