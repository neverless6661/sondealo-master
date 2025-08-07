<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    //
    protected $table = 'usuarios';
    protected $fillable = [
        'folio', 'usuario', 'nombre', 'password1', 'tipousr', 'identificador', 'sucursal', 'activado', 'facultad1', 'facultad2','facultad3','facultad4','facultad5','facultad6','facultad7','facultad8','facultad9', 'poder'
    ];

    public $timestamps = false;
}
