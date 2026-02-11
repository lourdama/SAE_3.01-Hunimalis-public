<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class TypePrestation extends Model
{
    use HasFactory, Cacheable;

    protected $table = 'typeprestation';
    protected $primaryKey = 'idtypeprestation';
    public $timestamps = false;

    protected $fillable = [
        'idmodule',
        'tpeprestation',
    ];

    public function module()
    {
        return $this->belongsTo(Module::class, 'idmodule', 'idmodule');
    }

    public function prestation(){
        return $this->hasMany(Prestation::class, 'idtypeprestation','idtypeprestation');
    }
}