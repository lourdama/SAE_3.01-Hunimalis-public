<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanningHeure extends Model
{
    protected $table = 'planningheure'; 
    protected $primaryKey = 'idplanningheure';
    public $timestamps = false;

    protected $fillable = [
        'idcreneau',
        'idplanning' 
    ];

    public function creneau()
    {
        return $this->belongsTo(CreneauHeure::class, 'idcreneau', 'idcreneau');
    }
    
    public function planning()
    {
        return $this->belongsTo(PlanningEmploye::class, 'idplanning', 'idplanning');
    }
}