<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class CategorieProduit extends Model
{
    use Cacheable;
    protected $table = 'categorieproduit';  
    protected $primaryKey = 'idcategorieproduit';
    public $timestamps = false;

    protected $fillable = [
        'libellecategorieproduit',
        'idsouscategorieproduit'
    ];

    public function sousCategorie()
    {
        return $this->belongsTo(
            SousCategorieProduit::class,
            'idsouscategorieproduit',
            'idsouscategorieproduit'
        )->withDefault();
    }
}
