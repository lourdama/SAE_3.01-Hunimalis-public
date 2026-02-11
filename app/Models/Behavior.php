<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class Behavior extends Model
{
    use HasFactory, Cacheable;

    protected $fillable = ['name', 'color', 'description'];

    public function animals()
    {
        return $this->belongsToMany(Animal::class, 'animal_behavior', 'behavior_id', 'animal_id');
    }
}