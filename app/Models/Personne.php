<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personne extends Model
{
    protected $table = 'personne';
    protected $primaryKey = 'idpersonne';
    public $timestamps = false;

    protected $fillable = [
        'nompersonne',
        'prenompersonne'
    ];

    public function client()
    {
        return $this->hasOne(Client::class, 'idpersonne', 'idpersonne');
    }
}