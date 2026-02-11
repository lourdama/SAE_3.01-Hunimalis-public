<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class Module extends Model
{
    use HasFactory, Cacheable;

    protected $table = 'modules';
    protected $primaryKey = 'idmodule';
    public $timestamps = false;

    protected $fillable = ['libellemodule', 'prixht', 'taxeapplicable'];
}