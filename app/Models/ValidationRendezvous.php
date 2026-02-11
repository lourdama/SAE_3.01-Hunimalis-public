<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ValidationRendezvous extends Model
{
    protected $table = 'validation_rendezvous';
    protected $primaryKey = 'idvalidation';
    public $timestamps = false; 

    protected $fillable = [
        'idpro',
        'daterdv',
        'heurerdv',
        'statut',
        'commentaire',
    ];

    public function professionnel()
    {
        return $this->belongsTo(Professionnel::class, 'idpro', 'idpro');
    }
}