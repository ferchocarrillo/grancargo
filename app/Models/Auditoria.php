<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auditoria extends Model
{
    protected $table = 'auditorias';

    protected $fillable = [

        'usuario_id',
        'auditable_type',
        'auditable_id',
        'accion',
        'datos_anteriores',
        'datos_nuevos',
        'motivo',
        'fecha_cambio',

    ];

    protected $casts = [

        'datos_anteriores' => 'array',
        'datos_nuevos' => 'array',
        'fecha_cambio' => 'datetime',

    ];

    public function auditable()
    {
        return $this->morphTo();
    }
}
