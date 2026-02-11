<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class Corpulence extends Model
{
    use Cacheable;
    
    protected $table = 'corpulence';
    protected $primaryKey = 'idcorpulence';
    public $timestamps = false;
}
