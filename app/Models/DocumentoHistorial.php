<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoHistorial extends Model
{
    protected $table = 'documento_historiales';    

    protected $fillable = [
        'documentable_id',
        'documentable_type',
        'usuario_id',
        'tipo',
        'motivo',
        'archivo_anterior',
        'archivo_nuevo',
        'fecha_expedicion_anterior',
        'fecha_expedicion_nueva',
        'vencimiento_anterior',
        'vencimiento_nuevo',
        'fecha_cambio',
    ];

    protected $casts = [
        'fecha_expedicion_anterior' => 'date',
        'fecha_expedicion_nueva' => 'date',
        'vencimiento_anterior' => 'date',
        'vencimiento_nuevo' => 'date',
        'fecha_cambio' => 'datetime',
    ];

    public function documentable()
    {
        return $this->morphTo();
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
