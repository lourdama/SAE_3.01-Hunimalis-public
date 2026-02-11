<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class SociabiliteHumains extends Model
{
    use Cacheable;
    
    protected $table = 'sociabilitehumains';
    protected $primaryKey = 'idsociabilitehumains';
    public $timestamps = false;

    protected $fillable = [
        'sociabilitehumains',
    ];
}
