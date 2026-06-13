<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Conductor;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;

class ConductorController extends Controller
{
    public function actualizar(
        Request $request,
        Conductor $conductor
    ) {

        $datos = $request->validate([

            'nombres' => 'required|string|max:255',

            'apellidos' => 'required|string|max:255',

            'cedula' => 'required|digits_between:5,20',

            'celular' => 'nullable|digits:10',

            'whatsapp' => 'nullable|digits:10',

            'rh' => 'nullable|string|max:10',

            'fecha_cumpleanos' => 'nullable|date',

            'camisa' => 'nullable|string|max:20',

            'pantalon' => 'nullable|string|max:20',

            'botas' => 'nullable|string|max:20',

            'observaciones' => 'nullable|string',

            'foto_conductor' =>
            'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',

        ]);

        /*
        |--------------------------------------------------------------------------
        | FOTO
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('foto_conductor')) {

            $ruta = $request
                ->file('foto_conductor')
                ->store('documentos', 'public');

            $datos['foto_conductor'] =
                'storage/' . $ruta;
        }

        /*
        |--------------------------------------------------------------------------
        | AUDITORÍA - ANTES
        |--------------------------------------------------------------------------
        */

        $antes = collect($conductor->toArray())
            ->except([
                'created_at',
                'updated_at'
            ])
            ->toArray();

        /*
        |--------------------------------------------------------------------------
        | ACTUALIZAR
        |--------------------------------------------------------------------------
        */

        $conductor->update($datos);

        /*
        |--------------------------------------------------------------------------
        | AUDITORÍA - DESPUÉS
        |--------------------------------------------------------------------------
        */

        $despues = collect(
            $conductor->fresh()->toArray()
        )
            ->except([
                'created_at',
                'updated_at'
            ])
            ->toArray();

        AuditoriaService::registrar(
            $conductor,
            $antes,
            $despues,
            'actualizacion',
            'Actualización de datos del conductor'
        );

        /*
        |--------------------------------------------------------------------------
        | RESPUESTA
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'success',
            'Conductor actualizado correctamente.'
        );
    }
}
