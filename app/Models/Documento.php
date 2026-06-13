<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Documento extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'documentos';

    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | RELACION POLIMORFICA
        |--------------------------------------------------------------------------
        */

        'documentable_id',
        'documentable_type',

        /*
        |--------------------------------------------------------------------------
        | DOCUMENTO
        |--------------------------------------------------------------------------
        */

        'tipo_documento',

        /*
        |--------------------------------------------------------------------------
        | INFORMACION DOCUMENTO
        |--------------------------------------------------------------------------
        */

        'numero_documento',

        'fecha_expedicion',

        /*
        |--------------------------------------------------------------------------
        | ESTADO
        |--------------------------------------------------------------------------
        */

        'estado',

        /*
        |--------------------------------------------------------------------------
        | VENCIMIENTO
        |--------------------------------------------------------------------------
        */

        'fecha_vencimiento',

        /*
        |--------------------------------------------------------------------------
        | ARCHIVO
        |--------------------------------------------------------------------------
        */

        'archivo',

        /*
        |--------------------------------------------------------------------------
        | ALERTAS
        |--------------------------------------------------------------------------
        */

        'dias_alerta',
        'alerta_activa',

        /*
        |--------------------------------------------------------------------------
        | CONTROL
        |--------------------------------------------------------------------------
        */

        'activo',

        /*
        |--------------------------------------------------------------------------
        | OBSERVACIONES
        |--------------------------------------------------------------------------
        */

        'observaciones',

    ];

    protected $casts = [

        'activo' => 'boolean',

        'alerta_activa' => 'boolean',

        'fecha_expedicion' => 'date',

        'fecha_vencimiento' => 'date',

    ];

    /*
    |--------------------------------------------------------------------------
    | RELACION POLIMORFICA
    |--------------------------------------------------------------------------
    */

    public function documentable()
    {
        return $this->morphTo();
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function getEstadoColorAttribute()
    {
        return match ($this->estado) {

            'OK'          => 'success',

            'Actualizada' => 'success',

            'En revision' => 'warning',

            'Vencida'     => 'danger',

            'faltante'    => 'danger',

            default       => 'secondary',
        };
    }

    public function getEstadoTextoAttribute()
    {
        return match ($this->estado) {

            'OK'          => 'APROBADO',

            'Actualizada' => 'ACTUALIZADA',

            'Vencida'     => 'VENCIDA',

            'En revision' => 'EN REVISIÓN',

            'faltante'    => 'FALTANTE',

            default       => 'N/A',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS ALERTAS
    |--------------------------------------------------------------------------
    */

    public function getDiasRestantesAttribute()
    {
        if (!$this->fecha_vencimiento) {

            return null;
        }

        return now()->diffInDays(
            $this->fecha_vencimiento,
            false
        );
    }

    public function getEstaVencidoAttribute()
    {
        if (!$this->fecha_vencimiento) {

            return false;
        }

        return now()->greaterThan(
            $this->fecha_vencimiento
        );
    }

    public function getEnAlertaAttribute()
    {
        if (!$this->fecha_vencimiento) {

            return false;
        }

        return now()->diffInDays(
            $this->fecha_vencimiento,
            false
        ) <= $this->dias_alerta;
    }
}
