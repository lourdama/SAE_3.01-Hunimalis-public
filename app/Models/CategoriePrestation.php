<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class CategoriePrestation extends Model
{
    use Cacheable;

    protected $table = 'categorieprestation';
    protected $primaryKey = 'idcategorieprestation';
    public $timestamps = false;

    protected $fillable = ['idsouscategoriesoin', 'libellecategorie'];

    public function sousCategorie()
    {
        return $this->belongsTo(SousCategorieSoin::class, 'idsouscategoriesoin', 'idsouscategoriesoin');
    }
}