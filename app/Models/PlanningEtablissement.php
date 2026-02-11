<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanningEtablissement extends Model
{
    use HasFactory;

    protected $table = 'planningetablissement';
    protected $primaryKey = 'idplanningetab';
    public $timestamps = false;

    protected $fillable = [
        'idpro',
        'idjoursemaine',
        'idtypejour',
        'heuredebut',
        'heurefin'
    ];

    public function professionnel()
    {
        return $this->belongsTo(Professionnel::class, 'idpro');
    }

    public function jourSemaine()
    {
        return $this->belongsTo(JourSemaine::class, 'idjoursemaine');
    }

    public function typeJour()
    {
        return $this->belongsTo(TypeJour::class, 'idtypejour');
    }
}