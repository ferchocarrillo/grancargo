<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Propietario extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'propietarios';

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
        'lugar_expedicion',
        'email',
        'rh',
        'fecha_cumpleanos',

        /*
        |--------------------------------------------------------------------------
        | CONTACTO
        |--------------------------------------------------------------------------
        */

        'celular',
        'whatsapp',

        /*
        |--------------------------------------------------------------------------
        | FOTO
        |--------------------------------------------------------------------------
        */

        'foto_propietario',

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
        return $this->morphMany(Documento::class, 'documentable');
    }

    public function auditorias()
    {
        return $this->morphMany(
            Auditoria::class,
            'auditable'
        )->latest('fecha_cambio');
    }
}
