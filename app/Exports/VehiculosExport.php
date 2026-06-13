<?php

namespace App\Exports;

use App\Models\Vehiculo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Services\EstadoDocumentalService;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;


class VehiculosExport implements
    FromCollection,
    WithHeadings,
    ShouldAutoSize,
    WithEvents
{
    protected array $filtros;

    public function __construct(
        array $filtros = []
    ) {
        $this->filtros = $filtros;
    }




    public function collection()
    {
        $query = Vehiculo::with([

            'documentos',

            'propietario_activo',
            'propietario_activo.documentos',

            'conductor_activo',
            'conductor_activo.documentos',

        ]);


        /*
|--------------------------------------------------------------------------
| ESTADO
|--------------------------------------------------------------------------
*/

        if (!empty($this->filtros['estado'])) {

            $query->where(

                'activo',

                $this->filtros['estado'] === 'activo'

            );
        }

        /*
|--------------------------------------------------------------------------
| PLACA
|--------------------------------------------------------------------------
*/

        if (!empty($this->filtros['placa'])) {

            $query->where(

                'placa',

                'like',

                '%' . $this->filtros['placa'] . '%'

            );
        }

        /*
|--------------------------------------------------------------------------
| MARCA
|--------------------------------------------------------------------------
*/

        if (!empty($this->filtros['marca'])) {

            $query->where(

                'marca',

                $this->filtros['marca']

            );
        }

        /*
|--------------------------------------------------------------------------
| TIPO VEHICULO
|--------------------------------------------------------------------------
*/

        if (!empty($this->filtros['tipo_vehiculo'])) {

            $query->where(

                'tipo_vehiculo',

                $this->filtros['tipo_vehiculo']

            );
        }

        /*
|--------------------------------------------------------------------------
| PROPIETARIO
|--------------------------------------------------------------------------
*/

        if (!empty($this->filtros['propietario_id'])) {

            $query->whereHas(

                'propietario_activo',

                function ($q) {

                    $q->where(

                        'id',

                        $this->filtros['propietario_id']

                    );
                }

            );
        }

        /*
|--------------------------------------------------------------------------
| CONDUCTOR
|--------------------------------------------------------------------------
*/

        if (!empty($this->filtros['conductor_id'])) {

            $query->whereHas(

                'conductor_activo',

                function ($q) {

                    $q->where(

                        'id',

                        $this->filtros['conductor_id']

                    );
                }

            );
        }

        $vehiculos = $query->get();

        $vehiculos = $vehiculos->map(

            function ($vehiculo) {

                $estado =
                    EstadoDocumentalService::analizar(
                        $vehiculo
                    );

                $vehiculo->estado_documental =
                    $estado['estado_documental'];

                $vehiculo->detalle_alertas =
                    $estado['detalle_alertas'];

                $vehiculo->alertas =
                    $estado['alertas'];

                $vehiculo->por_vencer =
                    $estado['por_vencer'];

                $vehiculo->vencidos =
                    $estado['vencidos'];

                return $vehiculo;
            }

        );
        /*
        |--------------------------------------------------------------------------
        | ESTADO DOCUMENTAL
        |--------------------------------------------------------------------------
        */

        if (
            !empty($this->filtros['estado_documental'])
        ) {

            $vehiculos =
                $vehiculos->filter(

                    fn($vehiculo) =>

                    $vehiculo->estado_documental
                        ===
                        $this->filtros['estado_documental']

                );
        }
        /*
|--------------------------------------------------------------------------
| ALERTAS
|--------------------------------------------------------------------------
*/

        if (
            !empty($this->filtros['alertas'])
        ) {

            switch ($this->filtros['alertas']) {

                case 'CON_ALERTAS':

                    $vehiculos =
                        $vehiculos->filter(

                            fn($vehiculo) =>

                            $vehiculo->alertas > 0

                        );

                    break;

                case 'SIN_ALERTAS':

                    $vehiculos =
                        $vehiculos->filter(

                            fn($vehiculo) =>

                            $vehiculo->alertas === 0

                        );

                    break;

                case 'VENCIDOS':

                    $vehiculos =
                        $vehiculos->filter(

                            fn($vehiculo) =>

                            $vehiculo->vencidos > 0

                        );

                    break;

                case 'POR_VENCER':

                    $vehiculos =
                        $vehiculos->filter(

                            fn($vehiculo) =>

                            $vehiculo->por_vencer > 0

                        );

                    break;
            }
        }
        return $vehiculos
            ->map(function ($vehiculo) {

                return [

                    'placa' =>
                    $vehiculo->placa,

                    'tipo_vehiculo' =>
                    $vehiculo->tipo_vehiculo,

                    'marca' =>
                    $vehiculo->marca,

                    'modelo' =>
                    $vehiculo->modelo,

                    'propietario' =>
                    trim(
                        optional(
                            $vehiculo->propietario_activo
                        )->nombres . ' ' .
                            optional(
                                $vehiculo->propietario_activo
                            )->apellidos
                    ),

                    'cedula_propietario' =>
                    optional(
                        $vehiculo->propietario_activo
                    )->cedula,

                    'conductor' =>
                    trim(
                        optional(
                            $vehiculo->conductor_activo
                        )->nombres . ' ' .
                            optional(
                                $vehiculo->conductor_activo
                            )->apellidos
                    ),

                    'cedula_conductor' =>
                    optional(
                        $vehiculo->conductor_activo
                    )->cedula,

                    'celular_conductor' =>
                    optional(
                        $vehiculo->conductor_activo
                    )->celular,

                    'estado_documental' =>
                    $vehiculo->estado_documental,

                    'alertas' =>
                    $vehiculo->alertas,

                    'estado' =>
                    $vehiculo->activo
                        ? 'ACTIVO'
                        : 'INACTIVO',

                ];
            });
    }

    public function headings(): array
    {
        return [

            'Placa',
            'Tipo vehículo',
            'Marca',
            'Modelo',
            'Propietario',
            'Cédula propietario',
            'Conductor',
            'Cédula conductor',
            'Celular conductor',
            'Estado documental',
            'Alertas',
            'Estado',

        ];
    }

    public function registerEvents(): array
    {
        return [

            AfterSheet::class => function (
                AfterSheet $event
            ) {

                $sheet =
                    $event->sheet->getDelegate();

                // Congelar encabezado
                $sheet->freezePane('A2');

                // Activar filtros Excel
                $sheet->setAutoFilter(
                    $sheet->calculateWorksheetDimension()
                );

                // Estilo encabezados
                $sheet
                    ->getStyle('A1:L1')
                    ->applyFromArray([

                        'font' => [

                            'bold' => true,

                            'color' => [
                                'rgb' => 'FFFFFF'
                            ],

                        ],

                        'fill' => [

                            'fillType' =>
                            \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,

                            'startColor' => [
                                'rgb' => '1F4E78'
                            ],

                        ],

                    ]);
            },

        ];
    }
}
