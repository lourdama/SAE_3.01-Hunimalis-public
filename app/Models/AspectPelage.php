<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class AspectPelage extends Model
{
    use Cacheable;
    
    protected $table = 'aspectpelage';    
    protected $primaryKey = 'idaspectpelage'; 
    public $timestamps = false;
}
