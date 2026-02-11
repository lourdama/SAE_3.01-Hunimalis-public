<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $table = 'reservation';
    protected $primaryKey = 'idreservation';
    public $timestamps = false;

    protected $fillable = [
        'idemploye', 
        'datereservation', 
        'heurereservation', 
        'statut'
    ];

    protected static function boot()
    {
        parent::boot();

        static::updating(function ($reservation) {
            
            if ($reservation->isDirty('statut')) {
                
                $estFacture = $reservation->reserver()->whereNotNull('numfacture')->exists();

                if ($estFacture) {
                    throw new \Exception("Action refusée : Ce rendez-vous est déjà facturé. Vous ne pouvez pas le modifier sans annuler la facture associée.");
                }
            }
        });
    }

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'idemploye');
    }

    public function reserver()
    {
        return $this->hasMany(Reserver::class, 'idreservation');
    }
}