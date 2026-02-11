<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;
use App\Models\Facture;
use App\Models\Commande;

class Client extends Authenticatable 
{
    use HasFactory, Notifiable;

    protected $table = 'client';
    protected $primaryKey = 'idclient';
    public $timestamps = false; 

    protected $fillable = [
        'idpersonne',
        'telclient',
        'email',       
        'mdp', 
        'photoprofil',        
        'adresserue',
        'adressecp',
        'adresseville',
        'adressepays',
        'solde'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function getAuthPassword()
    {
        return $this->mdp;
    }

    public function personne()
    {
        return $this->belongsTo(Personne::class, 'idpersonne', 'idpersonne');
    }

    public function animaux()
    {
        return $this->hasMany(Animal::class, 'idclient', 'idclient');
    }

    public function facture()
    {
        return $this->hasMany(Facture::class, 'idclient', 'idclient');
    }
    
    public function professionnels()
    {
        return $this->belongsToMany(\App\Models\Professionnel::class, 'client_pro', 'idclient', 'idpro');
    }
    public function photos()
    {
        return $this->hasMany(\App\Models\PhotoClient::class, 'idclient', 'idclient')
            ->orderBy('idphotoclient', 'desc');
    }

    public function rendezVous()
    {
        return $this->hasMany(Reserver::class, 'idclient', 'idclient');
    }
    public function commandes()
    {
        return $this->hasMany(Commande::class, 'idclient', 'idclient');
    }
}