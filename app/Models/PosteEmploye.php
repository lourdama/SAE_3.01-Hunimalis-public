<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class PosteEmploye extends Model
{
    use Cacheable;
    
    protected $table = 'posteemploye';
    protected $primaryKey = 'idposte';
    public $timestamps = false;

    protected $fillable = ['nomposte'];
    
    public function employes()
    {
        return $this->hasMany(Employe::class, 'idposte', 'idposte');
    }
}