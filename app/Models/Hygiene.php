<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class Hygiene extends Model
{
    use Cacheable;
    
    protected $table = 'hygiene';
    protected $primaryKey = 'idhygiene';
    public $timestamps = false;

    protected $fillable = [
        'niveauhygiene',
    ];
}
