<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class EspeceAnimal extends Model
{
    use Cacheable;
    
    protected $table = 'especeanimal';
    protected $primaryKey = 'idespece';
    public $timestamps = false;

    protected $fillable = [
        'espece',
    ];

    public function animaux()
    {
        return $this->hasMany(Animal::class, 'idespece', 'idespece');
    }
}