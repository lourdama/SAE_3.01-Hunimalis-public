<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LigneCommande extends Model
{
    use HasFactory;
    protected $fillable = [
        'commande_id',
        'idproduit',
        'quantite',
        'prix_unitaire_ttc' 
    ];

    public function produit() {
        return $this->belongsTo(Produit::class, 'idproduit', 'idproduit');
    }
}