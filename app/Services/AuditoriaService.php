<?php

namespace App\Services;

use App\Models\Auditoria;
use Illuminate\Support\Facades\Auth;

class AuditoriaService
{
    public static function registrar(
        $modelo,
        array $antes,
        array $despues,
        string $accion = 'actualizacion',
        ?string $motivo = null
    ) {

        $ignorar = [

            'id',
            'created_at',
            'updated_at',
            'deleted_at',

        ];

        $cambiosAntes = [];
        $cambiosDespues = [];

        foreach ($despues as $campo => $valorNuevo) {

            if (in_array($campo, $ignorar)) {
                continue;
            }

            $valorAnterior =
                $antes[$campo] ?? null;

            if ($valorAnterior != $valorNuevo) {

                $cambiosAntes[$campo] =
                    $valorAnterior;

                $cambiosDespues[$campo] =
                    $valorNuevo;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | NO HUBO CAMBIOS
        |--------------------------------------------------------------------------
        */

        if (empty($cambiosDespues)) {
            return;
        }

        Auditoria::create([

            'usuario_id' => Auth::id(),

            'auditable_type' => get_class($modelo),

            'auditable_id' => $modelo->id,

            'accion' => $accion,

            'datos_anteriores' =>
            $cambiosAntes,

            'datos_nuevos' =>
            $cambiosDespues,

            'motivo' => $motivo,

            'fecha_cambio' => now(),

        ]);
    }
}
