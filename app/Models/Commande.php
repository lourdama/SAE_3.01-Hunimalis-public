<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;
    
    protected $table = 'facture';
    protected $primaryKey = 'numfacture';
    public $timestamps = false;

    protected $guarded = [];

    public function client()
    {
        return $this->belongsTo(Client::class, 'idclient', 'idclient');
    }

    public function lignes()
    {
        return $this->hasMany(Acheter::class, 'numfacture', 'numfacture');
    }
}