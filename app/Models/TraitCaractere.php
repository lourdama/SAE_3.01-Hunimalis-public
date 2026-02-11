<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class TraitCaractere extends Model
{
    use Cacheable;
    
    protected $table = 'traitcaractere';
    protected $primaryKey = 'idtraitcaractere';
    public $timestamps = false;

    protected $fillable = [
        'traitdecaractere',
    ];
}
