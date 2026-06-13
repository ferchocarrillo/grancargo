<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use App\Models\Conductor;
use App\Models\Propietario;
use App\Models\Documento;
use App\Models\Auditoria;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $documentosVencidos = Documento::whereNotNull(
            'fecha_vencimiento'
        )
            ->whereDate(
                'fecha_vencimiento',
                '<',
                now()
            )
            ->count();

        $documentosPorVencer = Documento::whereNotNull(
            'fecha_vencimiento'
        )
            ->whereBetween(
                'fecha_vencimiento',
                [
                    now(),
                    now()->addDays(30)
                ]
            )
            ->count();

        $vehiculosSinConductor = Vehiculo::doesntHave(
            'conductor_activo'
        )->count();

        $vehiculosSinPropietario = Vehiculo::doesntHave(
            'propietario_activo'
        )->count();

        $auditorias = Auditoria::with([
            'auditable',
            'auditable.vehiculo'
        ])
            ->latest('fecha_cambio')
            ->take(20)
            ->get()
            ->map(function ($auditoria) {

                $placa = null;

                if ($auditoria->auditable instanceof \App\Models\Vehiculo) {

                    $placa = $auditoria->auditable->placa;
                } elseif ($auditoria->auditable instanceof \App\Models\Conductor) {

                    $placa = $auditoria->auditable->vehiculo?->placa;
                } elseif ($auditoria->auditable instanceof \App\Models\Propietario) {

                    $placa = $auditoria->auditable->vehiculo?->placa;
                }

                return [

                    'id' => $auditoria->id,
                    'placa' => $placa,
                    'accion' => $auditoria->accion,
                    'motivo' => $auditoria->motivo,
                    'fecha_cambio' => $auditoria->fecha_cambio,

                ];
            });

        return Inertia::render(
            'Admin/Dashboard',
            [

                'kpis' => [

                    'vehiculos' => Vehiculo::where(
                        'activo',
                        true
                    )->count(),

                    'conductores' => Conductor::where(
                        'activo',
                        true
                    )->count(),

                    'propietarios' => Propietario::where(
                        'activo',
                        true
                    )->count(),

                    'documentos_vencidos' =>
                    $documentosVencidos,

                    'documentos_por_vencer' =>
                    $documentosPorVencer,

                    'vehiculos_sin_conductor' =>
                    $vehiculosSinConductor,

                    'vehiculos_sin_propietario' =>
                    $vehiculosSinPropietario,

                ],

                'auditorias' => $auditorias,

            ]
        );
    }

    public function auditorias()
    {
        $auditorias = Auditoria::with([
            'auditable',
            'auditable.vehiculo'
        ])
            ->latest('fecha_cambio')
            ->get()
            ->map(function ($auditoria) {

                $placa = 'N/A';
                $tipo = 'N/A';

                if ($auditoria->auditable instanceof \App\Models\Vehiculo) {

                    $placa = $auditoria->auditable->placa;
                    $tipo = 'Vehículo';
                } elseif ($auditoria->auditable instanceof \App\Models\Conductor) {

                    $placa = $auditoria->auditable->vehiculo?->placa ?? 'N/A';
                    $tipo = 'Conductor';
                } elseif ($auditoria->auditable instanceof \App\Models\Propietario) {

                    $placa = $auditoria->auditable->vehiculo?->placa ?? 'N/A';
                    $tipo = 'Propietario';
                }

                return [

                    'id' => $auditoria->id,

                    'placa' => $placa,

                    'tipo' => $tipo,

                    'accion' => ucfirst(
                        $auditoria->accion
                    ),

                    'motivo' => $auditoria->motivo,

                    'campos_modificados' => implode(
                        ', ',
                        array_keys(
                            $auditoria->datos_nuevos ?? []
                        )
                    ),

                    'fecha_cambio' => $auditoria
                        ->fecha_cambio
                        ->format('d/m/Y H:i'),

                    'datos_anteriores' =>
                    $auditoria->datos_anteriores,

                    'datos_nuevos' =>
                    $auditoria->datos_nuevos,

                ];
            });

        return Inertia::render(
            'Admin/Auditorias',
            [
                'auditorias' => $auditorias
            ]
        );
    }
}
