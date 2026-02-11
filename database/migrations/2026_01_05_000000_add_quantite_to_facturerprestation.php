<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('facturerprestation', function (Blueprint $table) {
            if (!Schema::hasColumn('facturerprestation', 'quantitefacturee')) {
                $table->integer('quantitefacturee')->default(1);
            }
        });
    }

    public function down()
    {
        Schema::table('facturerprestation', function (Blueprint $table) {
            if (Schema::hasColumn('facturerprestation', 'quantitefacturee')) {
                $table->dropColumn('quantitefacturee');
            }
        });
    }
};