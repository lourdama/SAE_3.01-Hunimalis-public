<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class JourSemaine extends Model
{
    use Cacheable;
    
    protected $table = 'joursemaine';
    protected $primaryKey = 'idjoursemaine';
    public $timestamps = false;

    protected $fillable = ['joursemaine'];
}