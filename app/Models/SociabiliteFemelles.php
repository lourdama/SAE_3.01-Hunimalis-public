<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class SociabiliteFemelles extends Model
{
    use Cacheable;
    
    protected $table = 'sociabilitefemelles';
    protected $primaryKey = 'idsociabilitefemelles';
    public $timestamps = false;

    protected $fillable = [
        'sociabilitefemelles',
    ];
}
