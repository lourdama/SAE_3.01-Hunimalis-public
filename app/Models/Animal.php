<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Animal extends Model
{
    use HasFactory;

    protected $table = 'animal';
    protected $primaryKey = 'idanimal';
    public $timestamps = false;

    protected $fillable = [
        'idanimal',
        'idclient',
        'idespece',
        'idrace',
        'idracecroisement',
        'idsexe',
        'idcorpulence',
        'idoreilles',
        'idaspectpelage',
        'idcouleursyeux',
        'idcouleurprincipale',
        'idcouleursecondaire',
        'idhygiene',
        'idtraitcaractere',
        'idsociabilitemales',
        'idsociabilitefemelles',
        'idsociabilitehumains',
        'nomanimal',
        'datenaissanceanimal',
        'sterilise',
        'poids',
        'taille',
        'temperature',
        'comportement',
        'marchesautorisee',
        'photosautorisee',
        'protectioninterne',
        'protectionexterne',
        'griffeurmordeur',
        'degriffe',
        'photoanimal',
        'photo_path',
    ];

    protected $casts = [
        'datenaissanceanimal' => 'date',
        'sterilise' => 'boolean',
        'marchesautorisee' => 'boolean',
        'photosautorisee' => 'boolean',
        'protectioninterne' => 'boolean',
        'protectionexterne' => 'boolean',
        'griffeurmordeur' => 'boolean',
        'degriffe' => 'boolean',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'idclient', 'idclient');
    }

    public function espece()
    {
        return $this->belongsTo(EspeceAnimal::class, 'idespece', 'idespece');
    }

    public function race()
    {
        return $this->belongsTo(RaceAnimal::class, 'idrace', 'idrace');
    }

    public function raceCroisement() 
    {
        return $this->belongsTo(RaceAnimal::class, 'idracecroisement');
    }

    public function sexe() 
    {
        return $this->belongsTo(SexeAnimal::class, 'idsexe');
    }
    
    public function corpulence() 
    {
        return $this->belongsTo(Corpulence::class, 'idcorpulence');
    }
    
    public function oreilles() 
    {
        return $this->belongsTo(Oreilles::class, 'idoreilles');
    }
    
    public function aspectPelage() 
    {
        return $this->belongsTo(AspectPelage::class, 'idaspectpelage');
    }

    public function taillePelages()
    {
        return $this->belongsToMany(TaillePelage::class, 'aspectanimaltaillepelage', 'idanimal', 'idtaillepelage');
    }

    public function couleursYeux() 
    {
        return $this->belongsTo(CouleursYeux::class, 'idcouleursyeux');
    }
    
    public function couleurPrincipale() 
    {
        return $this->belongsTo(CouleurAnimal::class, 'idcouleurprincipale');
    }

    public function couleurSecondaire() 
    {
        return $this->belongsTo(CouleurAnimal::class, 'idcouleursecondaire');
    }
    
    public function hygiene() 
    {
        return $this->belongsTo(Hygiene::class, 'idhygiene');
    }
    
    public function traitCaractere() 
    {
        return $this->belongsTo(TraitCaractere::class, 'idtraitcaractere');
    }

    public function sociabiliteMales()
    {
        return $this->belongsTo(SociabiliteMales::class, 'idsociabilitemales', 'idsociabilitemales');
    }
    
    public function sociabiliteFemelles()
    {
        return $this->belongsTo(SociabiliteFemelles::class, 'idsociabilitefemelles', 'idsociabilitefemelles');
    }
    
    public function sociabiliteHumains()
    {
        return $this->belongsTo(SociabiliteHumains::class, 'idsociabilitehumains', 'idsociabilitehumains');
    }
    
    public function getAgeAttribute()
    {
        return Carbon::parse($this->datenaissanceanimal)->age . ' ans';
    }

    public function behaviors()
    {
        return $this->belongsToMany(Behavior::class, 'animal_behavior', 'animal_id', 'behavior_id');
    }
}