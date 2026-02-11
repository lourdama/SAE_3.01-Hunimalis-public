<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatutPrestation extends Model
{
    protected $table = 'statutprestation';
    protected $primaryKey = 'idstatut';
    public $timestamps = false;

    protected $fillable = ['statut'];
}