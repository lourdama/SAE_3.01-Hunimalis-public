<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class SociabiliteMales extends Model
{
    use Cacheable;

    protected $table = 'sociabilitemales';
    protected $primaryKey = 'idsociabilitemales';
    public $timestamps = false;

    protected $fillable = [
        'sociabilitemales',
    ];
}
