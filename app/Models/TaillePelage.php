<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class TaillePelage extends Model
{
    use Cacheable;

    protected $table = 'taillepelage';
    protected $primaryKey = 'idtaillepelage';
    public $timestamps = false;
}
