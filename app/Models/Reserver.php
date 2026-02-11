<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserver extends Model
{
    use HasFactory;
    protected $table = 'reserver';
    public $timestamps = false;
    
    protected $primaryKey = null; 
    public $incrementing = false;

    protected $fillable = [
        'idclient', 
        'idreservation', 
        'idprestation', 
        'numfacture', 
        'quantitereserver', 
        'idanimal' 
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'idreservation', 'idreservation');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'idclient', 'idclient');
    }

    public function prestation()
    {
        return $this->belongsTo(Prestation::class, 'idprestation', 'idprestation');
    }

    public function animal()
    {
        return $this->belongsTo(Animal::class, 'idanimal', 'idanimal');
    }
}