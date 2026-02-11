<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Acheter extends Model
{
    protected $table = 'acheter';  
    protected $primaryKey = 'idacheter';
    public $timestamps = false;

    protected $fillable = [
        'numfacture',
        'idproduit',
        'quantiteachetee',
        'prixht',
        'taxeapplicable'
    ];

    public function produit()
    {
        return $this->hasOne(
            Produit::class,
            'idproduit',        
            'idproduit'         
        )->withDefault();
    }

    public function facture()
    {
        return $this->hasOne(Facture::class, 'numfacture', 'numfacture');
    }
}