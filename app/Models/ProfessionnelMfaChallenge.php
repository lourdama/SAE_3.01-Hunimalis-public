<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionnelMfaChallenge extends Model
{
    protected $table = 'professionnel_mfa_challenge';
    protected $primaryKey = 'idchallenge';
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
