<?php

namespace App\Services;

use Carbon\Carbon;

class EstadoDocumentalService
{
    public static function analizar($vehiculo): array
    {
        $documentos = collect();

        $documentos = $documentos->merge(
            $vehiculo->documentos
        );

        if ($vehiculo->conductor_activo) {

            $documentos = $documentos->merge(
                $vehiculo->conductor_activo->documentos
            );
        }

        if ($vehiculo->propietario_activo) {

            $documentos = $documentos->merge(
                $vehiculo->propietario_activo->documentos
            );
        }

        $detalleAlertas = [];

        $faltantesCount = 0;
        $vencidosCount = 0;
        $porVencerCount = 0;

        foreach ($documentos as $documento) {

            $nombreDocumento = strtoupper(
                str_replace(
                    '_',
                    ' ',
                    $documento->tipo_documento
                )
            );

            /*
            |--------------------------------------------------------------------------
            | DOCUMENTO FALTANTE
            |--------------------------------------------------------------------------
            */

            if (
                strtolower(
                    trim($documento->estado)
                ) === 'faltante'
            ) {

                $detalleAlertas[] =
                    $nombreDocumento .
                    ' FALTANTE';

                $faltantesCount++;

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | SIN FECHA
            |--------------------------------------------------------------------------
            */

            if (!$documento->fecha_vencimiento) {
                continue;
            }

            $fechaVencimiento = Carbon::parse(
                $documento->fecha_vencimiento
            );

            $diasRestantes = now()
                ->startOfDay()
                ->diffInDays(
                    $fechaVencimiento
                        ->copy()
                        ->startOfDay(),
                    false
                );

            /*
            |--------------------------------------------------------------------------
            | VENCIDO
            |--------------------------------------------------------------------------
            */

            if ($diasRestantes < 0) {

                $detalleAlertas[] =
                    $nombreDocumento .
                    ' VENCIDO (' .
                    abs($diasRestantes) .
                    ' días)';

                $vencidosCount++;

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | DIAS ALERTA
            |--------------------------------------------------------------------------
            */

            $diasAlerta = in_array(
                $documento->tipo_documento,
                [
                    'arl',
                    'seguridad_social'
                ]
            )
                ? 5
                : 30;

            /*
            |--------------------------------------------------------------------------
            | POR VENCER
            |--------------------------------------------------------------------------
            */

            if (
                $diasRestantes >= 0 &&
                $diasRestantes <= $diasAlerta
            ) {

                $detalleAlertas[] =
                    $nombreDocumento .
                    ' POR VENCER (' .
                    $diasRestantes .
                    ' días)';

                $porVencerCount++;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | DOCUMENTOS QUE INACTIVAN
        |--------------------------------------------------------------------------
        */

        $vencidosInactivan = false;

        foreach ($documentos as $documento) {

            if (!$documento->fecha_vencimiento) {
                continue;
            }

            $fechaVencimiento = Carbon::parse(
                $documento->fecha_vencimiento
            );

            $diasRestantes = now()
                ->startOfDay()
                ->diffInDays(
                    $fechaVencimiento
                        ->copy()
                        ->startOfDay(),
                    false
                );

            if ($diasRestantes < 0) {

                if (
                    !in_array(
                        $documento->tipo_documento,
                        [
                            'arl',
                            'seguridad_social'
                        ]
                    )
                ) {

                    $vencidosInactivan = true;
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | ESTADO DOCUMENTAL
        |--------------------------------------------------------------------------
        */

        $estadoDocumental = 'COMPLETA';

        if ($faltantesCount > 0) {

            $estadoDocumental = 'FALTANTE';
        } elseif ($vencidosCount > 0) {

            $estadoDocumental = 'VENCIDA';
        }

        return [

            'estado_documental' =>
            $estadoDocumental,

            'detalle_alertas' =>
            $detalleAlertas,

            'alertas' =>
            count($detalleAlertas),

            'por_vencer' =>
            $porVencerCount,

            'vencidos' =>
            $vencidosCount,

            'faltantes' =>
            $faltantesCount,

            'vencidos_inactivan' =>
            $vencidosInactivan,

        ];
    }
}
