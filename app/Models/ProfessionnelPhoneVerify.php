<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionnelPhoneVerify extends Model
{
    protected $table = 'professionnel_phone_verify';
    protected $primaryKey = 'idverify';
    public $timestamps = false;

    protected $fillable = [
        'idpro',
        'code_hash',
        'expires_at',
        'attempts',
        'created_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
    ];
}
