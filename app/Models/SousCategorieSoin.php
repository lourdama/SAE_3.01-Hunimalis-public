<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SousCategorieSoin extends Model
{
    use HasFactory;

    protected $table = 'souscategoriesoin';
    protected $primaryKey = 'idsouscategoriesoin';
    public $timestamps = false;


    protected $fillable = [
        'nomsouscategorie', 
    ];

    public function prestations()
    {
        return $this->hasMany(Prestation::class, 'idsouscategoriesoin', 'idsouscategoriesoin');
    }


    public function categorieLabel()
    {
        return $this->hasOne(CategoriePrestation::class, 'idsouscategoriesoin', 'idsouscategoriesoin');
    }
}