<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehiculo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vehiculos';

    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | VEHICULO
        |--------------------------------------------------------------------------
        */

        'placa',
        'tipo_vehiculo',
        'imagen',
        'modelo',
        'marca',

        /*
        |--------------------------------------------------------------------------
        | CONTROL
        |--------------------------------------------------------------------------
        */

        'activo',
        'observaciones',

    ];

    protected $casts = [

        'activo' => 'boolean',

    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    public function conductores()
    {
        return $this->hasMany(Conductor::class);
    }

    public function propietarios()
    {
        return $this->hasMany(Propietario::class);
    }

    // public function movimientos()
    // {
    //     return $this->hasMany(MovimientoVolqueta::class);
    // }

    public function documentos()
    {
        return $this->morphMany(Documento::class, 'documentable');
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIONES ACTIVAS
    |--------------------------------------------------------------------------
    */

    public function conductor_activo()
    {
        return $this->hasOne(Conductor::class)
            ->where('activo', true);
    }

    public function propietario_activo()
    {
        return $this->hasOne(Propietario::class)
            ->where('activo', true);
    }

    public function historialConductores()
    {
        return $this->hasMany(
            HistorialConductor::class
        );
    }

    public function historialPropietarios()
    {
        return $this->hasMany(
            HistorialPropietario::class
        );
    }

    public function auditorias()
    {
        return $this->morphMany(
            Auditoria::class,
            'auditable'
        )->latest('fecha_cambio');
    }
}
