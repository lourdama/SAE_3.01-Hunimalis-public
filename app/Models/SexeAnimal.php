<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class SexeAnimal extends Model
{
    use Cacheable;

    protected $table = 'sexeanimal';
    protected $primaryKey = 'idsexe';
    public $timestamps = false;

    protected $fillable = ['sexeanimal'];
}