<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Service;
use App\Models\Prestation;

class Professionnel extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'professionnel';
    protected $primaryKey = 'idpro';
    public $timestamps = false;

    protected $casts = [
        'mfa_enabled' => 'boolean',
        'telpro_verified_at' => 'datetime',
    ];

    protected $fillable = [
        'nompro',
        'prenompro',
        'nometablissement',
        'civilite',
        'telpro',
        'emailpro',
        'mdp',              
        'ribpro',
        'siretpro',
        'numtva',
        'adresserue',
        'adressecp',
        'adresseville',
        'adressepays',
        'latitude',     
        'longitude',   
        'statut_validation', 
        'date_validation',
        'statut_creation'  
    ];

    public function getAuthPassword()
    {
        return $this->mdp;
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function employes()
    {
        return $this->hasMany(Employe::class, 'idpro', 'idpro');
    }

    public function rendezvousValidations()
    {
        return $this->hasMany(ValidationRendezvous::class, 'idpro', 'idpro');
    }

    public function modules()
    {
        return $this->belongsToMany(Module::class, 'composer', 'idpro', 'idmodule');
    }
  
    public function services()
    {
        return $this->hasMany(Service::class, 'idpro', 'idpro');
    }

    public function prestations()
    {
        return $this->hasMany(Prestation::class, 'idpro', 'idpro');
    }

    public function planningEtablissement()
    {
        return $this->hasMany(PlanningEtablissement::class, 'idpro');
    }

    public function produits()
    {
        return $this->hasMany(Produit::class, 'idpro', 'idpro');
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class, 'idpro', 'idpro');
    }

    public function codesPromo()
    {
        return $this->hasMany(CodePromo::class, 'idpro', 'idpro');
    }

    
    public function getEmailForPasswordReset()
    {
        return $this->emailpro;
    }

    public function routeNotificationForMail($notification)
    {
        return $this->emailpro;
    }
}