<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;

class Employe extends Authenticatable
{
    use Notifiable;
    protected $table = 'employe';
    protected $primaryKey = 'idemploye';
    public $timestamps = false;

    protected $fillable = [
        'idpersonne', 
        'idpro', 
        'idposte', 
        'civiliteemploye', 
        'mdp',
        'email'
    ];

    public function getAuthPassword()
    {
        return $this->mdp;
    }

    public function personne()
    {
        return $this->belongsTo(Personne::class, 'idpersonne', 'idpersonne');
    }

    public function poste()
    {
        return $this->belongsTo(PosteEmploye::class, 'idposte', 'idposte');
    }
    
    public function professionnel()
    {
        return $this->belongsTo(Professionnel::class, 'idpro', 'idpro');
    }

    public function planningEmployes()
    {
        return $this->hasMany(PlanningEmploye::class, 'idemploye', 'idemploye');
    }
}