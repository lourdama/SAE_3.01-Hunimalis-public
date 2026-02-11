<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class RaceAnimal extends Model
{
    use Cacheable;

    protected $table = 'raceanimal';
    protected $primaryKey = 'idrace';
    public $timestamps = false;
}