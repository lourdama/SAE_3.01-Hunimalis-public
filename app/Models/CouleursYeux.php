<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class CouleursYeux extends Model
{
    use Cacheable;

    protected $table = 'couleursyeux';
    protected $primaryKey = 'idcouleursyeux';
    public $timestamps = false;
}
