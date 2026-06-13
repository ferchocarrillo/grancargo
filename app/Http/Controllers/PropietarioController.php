<?php

namespace App\Http\Controllers;

use App\Models\Propietario;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;

class PropietarioController extends Controller
{
    public function actualizar(
        Request $request,
        Propietario $propietario
    ) {

        /*
        |--------------------------------------------------------------------------
        | ESTADO ANTERIOR
        |--------------------------------------------------------------------------
        */

        $antes = collect(
            $propietario->toArray()
        )
        ->except([
            'created_at',
            'updated_at',
        ])
        ->toArray();

        /*
        |--------------------------------------------------------------------------
        | VALIDAR
        |--------------------------------------------------------------------------
        */

        $datos = $request->validate([

            'nombres' =>
                'required|string|max:255',

            'apellidos' =>
                'required|string|max:255',

            'cedula' =>
                'required|string|max:20',

            'lugar_expedicion' =>
                'nullable|string|max:255',

            'email' =>
                'nullable|email|max:255',

            'rh' =>
                'nullable|string|max:10',

            'fecha_cumpleanos' =>
                'nullable|date',

            'celular' =>
                'nullable|digits:10',

            'whatsapp' =>
                'nullable|digits:10',

            'observaciones' =>
                'nullable|string',

            'foto_propietario' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',

        ]);

        /*
        |--------------------------------------------------------------------------
        | FOTO
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('foto_propietario')) {

            $ruta = $request
                ->file('foto_propietario')
                ->store(
                    'documentos',
                    'public'
                );

            $datos['foto_propietario'] =
                'storage/' . $ruta;
        }

        /*
        |--------------------------------------------------------------------------
        | ACTUALIZAR
        |--------------------------------------------------------------------------
        */

        $propietario->update($datos);

        /*
        |--------------------------------------------------------------------------
        | ESTADO NUEVO
        |--------------------------------------------------------------------------
        */

        $despues = collect(
            $propietario
                ->fresh()
                ->toArray()
        )
        ->except([
            'created_at',
            'updated_at',
        ])
        ->toArray();

        /*
        |--------------------------------------------------------------------------
        | AUDITORIA
        |--------------------------------------------------------------------------
        */

        AuditoriaService::registrar(

            $propietario,

            $antes,

            $despues,

            'actualizacion',

            'Actualización de datos del propietario'

        );

        /*
        |--------------------------------------------------------------------------
        | RESPUESTA
        |--------------------------------------------------------------------------
        */

        return back()->with(

            'success',

            'Propietario actualizado correctamente.'

        );
    }
}