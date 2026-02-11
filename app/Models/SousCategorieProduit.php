<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class SousCategorieProduit extends Model
{
    use Cacheable;
    
    protected $table = 'souscategorieproduit';
    protected $primaryKey = 'idsouscategorieproduit';
    public $timestamps = false;

    protected $fillable = [
        'libellesouscategorie'
    ];


    public function categorie()
    {
        return $this->hasOne(
            CategorieProduit::class,
            'idsouscategorieproduit',
            'idsouscategorieproduit'
        )->withDefault();
    }

    public function produits()
    {
        return $this->hasMany(
            Produit::class,
            'idsouscategorieproduit',
            'idsouscategorieproduit'
        );
    }
}
