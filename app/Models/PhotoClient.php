<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoClient extends Model
{
    protected $table = 'photoclient';
    protected $primaryKey = 'idphotoclient';
    public $timestamps = true;

    protected $fillable = [
        'idclient',
        'cheminphoto',
        'legende',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'idclient', 'idclient');
    }
}
