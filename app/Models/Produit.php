<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class Produit extends Model
{
    use HasFactory, Cacheable;

    protected $table = 'produit';
    protected $primaryKey = 'idproduit';
    public $timestamps = false;
    protected $guarded = [];

    protected $fillable = [
        'idpro', 
        'idsouscategorieproduit',
        'nomproduit',
        'numserie',
        'numlot',
        'description',
        'prixachat',
        'prixht',
        'taxeapplicable',
        'imagepath',
        'stock'
    ];

    protected $appends = ['stock_previsionnel'];

    public function sousCategorie()
    {
        return $this->belongsTo(
            SousCategorieProduit::class,'idsouscategorieproduit', 'idsouscategorieproduit'
        )->withDefault();
    }

    public function categorie()
    {
        return $this->belongsTo(SousCategorieProduit::class, 'idsouscategorieproduit', 'idsouscategorieproduit');
    }
    
    public function getPrixTtcAttribute()
    {
        return $this->prixht * (1 + ($this->taxeapplicable / 100));
    }

    public function professionnel()
    {
        return $this->belongsTo(Professionnel::class, 'idpro', 'idpro');
    }

    public function lignesAchats()
    {
        return $this->hasMany(Acheter::class, 'idproduit', 'idproduit');
    }

    public function getStockPrevisionnelAttribute()
    {
        $quantiteReservee = $this->lignesAchats()
            ->whereHas('facture', function($query) {
                $query->where('statut_livraison', '!=', 'livree');
            })
            ->sum('quantiteachetee');

        return max(0, $this->stock - $quantiteReservee);
    }

}