<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Prestation;

class Facture extends Model
{
    protected $table = 'facture';
    protected $primaryKey = 'numfacture';
    public $timestamps = false;

    protected $fillable = [
        'numfacture',
        'idreservation',
        'idclient',
        'idmodereglement',
        'datefacture',
        'dateecheance',
        'montanttotal',
        'statutpaiement',
        'idpro',
    ];

    public function client(){
        return $this->hasOne(Client::class, 'idclient', 'idclient');
    }

    public function modeReglement()
    {
        return $this->hasOne(ModeReglement::class, 'idmodereglement', 'numfacture');
    }

    public function achats()
    {
        return $this->hasMany(Acheter::class, 'numfacture', 'numfacture');
    }

    public function prestation()
    {
        return $this->belongsToMany(
            Prestation::class,
            'facturerprestation', 
            'numfacture',         
            'idprestation'        
        );
    }
    
    public function reservations()
    {
        return $this->hasMany(Reserver::class, 'numfacture', 'numfacture');
    }

    public function professionnel()
    {
        return $this->belongsTo(Professionnel::class, 'idpro', 'idpro');
    }

    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'acheter', 'numfacture', 'idproduit')
                    ->withPivot('quantiteachetee', 'prixht', 'taxeapplicable');
    }
}