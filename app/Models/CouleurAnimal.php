<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CouleurAnimal extends Model
{
    protected $table = 'couleuranimal';
    protected $primaryKey = 'idcouleuranimal';
    public $timestamps = false;
}
