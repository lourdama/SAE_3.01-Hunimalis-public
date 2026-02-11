<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreneauHeure extends Model
{
    protected $table = 'creneauheure';
    protected $primaryKey = 'idcreneau';
    public $timestamps = false;

    protected $fillable = ['heuredebut', 'heurefin'];
}