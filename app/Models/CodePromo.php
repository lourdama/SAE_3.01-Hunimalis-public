<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Cacheable;

class CodePromo extends Model
{
    use HasFactory, Cacheable;

    protected $table = 'codepromo'; 
    protected $primaryKey = 'idcode'; 
    public $timestamps = false; 

    protected $fillable = [
        'contenucode',
        'valeur',
        'typepromo', 
        'idpro'
    ];
}