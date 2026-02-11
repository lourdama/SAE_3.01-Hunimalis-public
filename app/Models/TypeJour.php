<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class TypeJour extends Model
{
    use Cacheable;
    
    protected $table = 'typejour';
    protected $primaryKey = 'idtypejour';
    public $timestamps = false;

    protected $fillable = ['typejour'];
}