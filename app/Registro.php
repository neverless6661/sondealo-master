<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Registro extends Model
{
    //
    protected $table = 'registros';
    protected $fillable = [
        'usuario', 'contra', 'nombre', 'correo', 'customer_id', 'empresa', 'telefono', 'activado', 'poder', 'identificador'
    ];

    public $timestamps = false;

    public function plan()
    {
        return $this->belongsToMany('App\Plan','registros_planes','registros_id','planes_id','fecha_adquirido','fecha_inicio','fecha_vencimiento');
    }
}
