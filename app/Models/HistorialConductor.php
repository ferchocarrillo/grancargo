<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialConductor extends Model
{
    protected $table = 'historial_conductores';

    protected $fillable = [

        'vehiculo_id',
        'conductor_anterior_id',
        'conductor_nuevo_id',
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

    public function conductorAnterior()
    {
        return $this->belongsTo(
            Conductor::class,
            'conductor_anterior_id'
        );
    }

    public function conductorNuevo()
    {
        return $this->belongsTo(
            Conductor::class,
            'conductor_nuevo_id'
        );
    }
}
