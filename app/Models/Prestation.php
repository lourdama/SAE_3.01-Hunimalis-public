<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class Prestation extends Model
{
    use HasFactory, Cacheable;

    protected $table = 'prestation';
    protected $primaryKey = 'idprestation';
    public $timestamps = false;

    protected $fillable = [
        'idpro',
        'idtypeprestation',
        'idsouscategoriesoin',
        'idstatut',
        'nomprestation',
        'prixht',
        'taxeapplicable',
        'dureeenminute',
        'tailleanimal',
        'taillepoils',
    ];

    public function type()
    {
        return $this->belongsTo(TypePrestation::class, 'idtypeprestation', 'idtypeprestation');
    }

    public function sousCategorie()
    {
        return $this->belongsTo(SousCategorieSoin::class, 'idsouscategoriesoin', 'idsouscategoriesoin');
    }

    public function statut()
    {
        return $this->belongsTo(StatutPrestation::class, 'idstatut', 'idstatut');
    }

    public function especes()
    {
        return $this->belongsToMany(EspeceAnimal::class, 'especeprestation', 'idprestation', 'idespece');
    }
    
    public function getPrixTtcAttribute()
    {
        return $this->prixht * (1 + ($this->taxeapplicable / 100));
    }

    public function employes()
    {
        return $this->belongsToMany(Employe::class, 'prestation_employe', 'idprestation', 'idemploye');
    }

    public function typeprestation(){
        return $this->hasOne(TypePrestation::class,'idtypeprestation','idtypeprestation');
    }

    public function facture()
    {
        return $this->belongsTo(Facture::class, 'reserver', 'idprestation', 'numfacture');
    }

    public function professionnel()
    {
        return $this->belongsTo(Professionnel::class, 'idpro', 'idpro');
    }

    public function toiletteur()
    {
        return $this->belongsTo(Professionnel::class, 'idpro', 'idpro');
    }
}