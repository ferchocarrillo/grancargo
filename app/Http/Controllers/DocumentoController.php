<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Documento;
use Carbon\Carbon;
use App\Models\DocumentoHistorial;


class DocumentoController extends Controller
{
public function renovar(
Request $request,
Documento $documento
) {


$request->validate([
    'archivo' => 'required|file|mimes:jpg,jpeg,png,pdf,webp',
    'motivo' => 'nullable|string|max:1000',
]);

$rutaArchivo = $request
    ->file('archivo')
    ->store('documentos', 'public');

$fechaExpedicion = $request->fecha_expedicion
    ? Carbon::parse(
        preg_replace(
            '/\s*\(.*\)$/',
            '',
            $request->fecha_expedicion
        )
    )->format('Y-m-d')
    : null;

$fechaVencimiento = null;

switch ($documento->tipo_documento) {

    case 'soat':

    case 'rtm':

    case 'poliza':

        if ($fechaExpedicion) {

            $fechaVencimiento = Carbon::parse(
                $fechaExpedicion
            )
                ->addYear()
                ->format('Y-m-d');
        }

        break;

    case 'arl':

    case 'seguridad_social':

        if ($fechaExpedicion) {

            $fechaVencimiento = Carbon::parse(
                $fechaExpedicion
            )
                ->addMonth()
                ->format('Y-m-d');
        }

        break;
}
        DocumentoHistorial::create([

            'documentable_id' =>
            $documento->documentable_id,

            'documentable_type' =>
            $documento->documentable_type,

            'usuario_id' =>
            auth()->id(),

            'tipo' =>
            'RENOVACION',

            'motivo' =>
            $request->motivo,

            'archivo_anterior' =>
            $documento->archivo,

            'archivo_nuevo' =>
            'storage/' . $rutaArchivo,

            'fecha_expedicion_anterior' =>
            $documento->fecha_expedicion,

            'fecha_expedicion_nueva' =>
            $fechaExpedicion,

            'vencimiento_anterior' =>
            $documento->fecha_vencimiento,

            'vencimiento_nuevo' =>
            $fechaVencimiento,

            'fecha_cambio' =>
            now(),

        ]);
$documento->update([

    'archivo' => 'storage/' . $rutaArchivo,

    'fecha_expedicion' => $fechaExpedicion,

    'fecha_vencimiento' => $fechaVencimiento,

    'estado' => 'OK',

]);

return back()->with(
    'success',
    'Documento renovado correctamente.'
);


}

}
