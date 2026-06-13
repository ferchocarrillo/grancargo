<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Conductor extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'conductores';

    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | RELACION
        |--------------------------------------------------------------------------
        */

        'vehiculo_id',

        /*
        |--------------------------------------------------------------------------
        | DATOS PERSONALES
        |--------------------------------------------------------------------------
        */

        'nombres',
        'apellidos',
        'cedula',
        /*
        |--------------------------------------------------------------------------
        | CONTACTO
        |--------------------------------------------------------------------------
        */

        'celular',
        'whatsapp',

        /*
        |--------------------------------------------------------------------------
        | INFORMACION PERSONAL
        |--------------------------------------------------------------------------
        */

        'rh',
        'fecha_cumpleanos',

        /*
        |--------------------------------------------------------------------------
        | FOTO
        |--------------------------------------------------------------------------
        */

        'foto_conductor',

        /*
        |--------------------------------------------------------------------------
        | DOTACION
        |--------------------------------------------------------------------------
        */

        'camisa',
        'pantalon',
        'botas',

        /*
        |--------------------------------------------------------------------------
        | HISTORIAL
        |--------------------------------------------------------------------------
        */

        'activo',
        'fecha_inicio',
        'fecha_fin',

        /*
        |--------------------------------------------------------------------------
        | OBSERVACIONES
        |--------------------------------------------------------------------------
        */

        'observaciones',

    ];

    protected $casts = [

        'activo' => 'boolean',

        'fecha_inicio' => 'date',

        'fecha_fin' => 'date',

        'fecha_cumpleanos' => 'date',

    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class);
    }

    public function documentos()
    {
        return $this->morphMany(
            Documento::class,
            'documentable'
        );
    }

    public function cedulaDocumento()
    {
        return $this->morphOne(
            Documento::class,
            'documentable'
        )->where(
            'tipo_documento',
            'cedula_conductor'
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
