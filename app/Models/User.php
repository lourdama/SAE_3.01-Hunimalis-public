<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Professionnel;
use App\Models\Client;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    
    protected $hidden = [
        'password',
        'remember_token',
    ];

    
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function professionnel() 
    {
        return $this->hasOne(Professionnel::class, 'user_id'); 
    }
    public function client()
    {
        return $this->hasOne(Client::class, 'user_id'); 
    }
    public function employe()
    {
        return $this->hasOne(Employe::class, 'user_id');
    }
}
