<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialPropietario extends Model
{
    protected $table = 'historial_propietarios';

    protected $fillable = [

        'vehiculo_id',
        'propietario_anterior_id',
        'propietario_nuevo_id',
        'motivo',
        'fecha_cambio',

    ];

    protected $casts = [

        'fecha_cambio' => 'datetime',

    ];

    public function vehiculo()
    {
        return $this->belongsTo(
            Vehiculo::class
        );
    }

    public function propietarioAnterior()
    {
        return $this->belongsTo(
            Propietario::class,
            'propietario_anterior_id'
        );
    }

    public function propietarioNuevo()
    {
        return $this->belongsTo(
            Propietario::class,
            'propietario_nuevo_id'
        );
    }
}
