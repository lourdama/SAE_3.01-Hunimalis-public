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
        Schema::table('professionnel', function (Blueprint $table) {
            $table->string('google_id')->nullable()->after('idpro'); // On stocke l'ID Google
            $table->string('mdp')->nullable()->change(); // Le mot de passe devient optionnel
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('professionnel', function (Blueprint $table) {
            //
        });
    }
};
