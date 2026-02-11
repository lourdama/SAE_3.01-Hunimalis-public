<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('client', function (Blueprint $table) {
            $table->string('google_id')->nullable()->after('email'); // Adaptez 'email' selon votre colonne réelle
        });
    }

    public function down()
    {
        Schema::table('client', function (Blueprint $table) {
            $table->dropColumn('google_id');
        });
    }
};