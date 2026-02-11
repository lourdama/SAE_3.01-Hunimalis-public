<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModeReglement extends Model
{
    protected $table = 'modereglement';
    protected $primaryKey = 'idmodereglement';
    public $timestamps = false;

    protected $fillable = [
        'idmodereglement',
        'modereglement',
    ];

    public function facture()
    {
        return $this->hasMany(Facture::class, 'numpersonne', 'idclient');
    }
}

