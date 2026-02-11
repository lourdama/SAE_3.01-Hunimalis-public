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
        Schema::table('reservation', function (Blueprint $table) {
            // Par défaut, un RDV est 'VALIDE'. Il pourra devenir 'ABSENT' ou 'ANNULE'.
            $table->string('statut')->default('VALIDE')->after('heurereservation');
        });
    }
    
    public function down()
    {
        Schema::table('reservation', function (Blueprint $table) {
            $table->dropColumn('statut');
        });
    }
};
