<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanningEmploye extends Model
{
    protected $table = 'planningemploye';
    protected $primaryKey = 'idplanning';
    public $timestamps = false;

    protected $fillable = ['idemploye', 'idjoursemaine', 'idtypejour'];

    public function planningHeures()
    {
        return $this->hasMany(PlanningHeure::class, 'idplanning', 'idplanning');
    }
    
    public function employe()
    {
        return $this->belongsTo(Employe::class, 'idemploye', 'idemploye');
    }
}