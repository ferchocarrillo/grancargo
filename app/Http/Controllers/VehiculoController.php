<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Conductor;
use App\Models\Documento;
use App\Models\DocumentoHistorial;
use App\Models\Propietario;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Vehiculo;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\EstadoDocumentalService;


class VehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $vehiculos = Vehiculo::with([

            'documentos',
            'conductor_activo.documentos',
            'propietario_activo.documentos'

        ])->latest()->get();

        $documentacionCompleta = 0;
        $documentosVencidos = 0;
        $documentosFaltantes = 0;
        $documentosPorVencer = 0;

        foreach ($vehiculos as $vehiculo) {

            $estado = EstadoDocumentalService::analizar(
                $vehiculo
            );

            $vehiculo->detalle_alertas =
                $estado['detalle_alertas'];

            $vehiculo->alertas =
                $estado['alertas'];

            $vehiculo->estado_documental =
                $estado['estado_documental'];

            if (
                $estado['estado_documental']
                === 'FALTANTE'
            ) {

                $documentosFaltantes++;

                continue;
            }

            if (
                $estado['estado_documental']
                === 'VENCIDA'
            ) {

                $documentosVencidos++;

                if (
                    $estado['vencidos_inactivan']
                ) {

                    $vehiculo->activo = false;
                }

                continue;
            }

            if (
                $estado['por_vencer'] > 0
            ) {

                $documentosPorVencer++;
            }

            $documentacionCompleta++;
        }
        return Inertia::render(
            'Admin/Vehiculos/Index',
            [

                'vehiculos' => $vehiculos,

                'stats' => [

                    'total' => $vehiculos->count(),

                    'documentacionCompleta' =>
                    $documentacionCompleta,

                    'documentosVencidos' =>
                    $documentosVencidos,

                    'documentosPorVencer' =>
                    $documentosPorVencer,

                    'documentosFaltantes' =>
                    $documentosFaltantes,

                ],

                'marcas' => $vehiculos
                    ->pluck('marca')
                    ->filter()
                    ->unique()
                    ->sort()
                    ->values(),

                'tiposVehiculo' => $vehiculos
                    ->pluck('tipo_vehiculo')
                    ->filter()
                    ->unique()
                    ->sort()
                    ->values(),

                'propietarios' => $vehiculos
                    ->filter(fn($v) => $v->propietario_activo)
                    ->map(fn($v) => [

                        'id' => $v->propietario_activo->id,

                        'nombre' =>
                        trim(
                            $v->propietario_activo->nombres .
                                ' ' .
                                $v->propietario_activo->apellidos
                        ),

                    ])
                    ->unique('id')
                    ->values(),

                'conductores' => $vehiculos
                    ->filter(fn($v) => $v->conductor_activo)
                    ->map(fn($v) => [

                        'id' => $v->conductor_activo->id,

                        'nombre' =>
                        trim(
                            $v->conductor_activo->nombres .
                                ' ' .
                                $v->conductor_activo->apellidos
                        ),

                    ])
                    ->unique('id')
                    ->values(),

            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();


        try {

            /*
    |--------------------------------------------------------------------------
    | VEHICULO
    |--------------------------------------------------------------------------
    */

            $rutaVehiculo = $this->guardarArchivo(
                $request->foto_vehiculo_archivo,
                'foto_vehiculo',
                $request->placa
            );

            $vehiculo = new Vehiculo();

            $vehiculo->placa =
                $request->placa;

            $vehiculo->marca =
                $request->marca;

            $vehiculo->modelo =
                $request->modelo;

            $vehiculo->tipo_vehiculo =
                $request->tipo_vehiculo;

            $vehiculo->imagen =
                $rutaVehiculo;

            $vehiculo->activo =
                true;

            $vehiculo->observaciones =
                $request->observaciones;

            $vehiculo->save();


            /*
|--------------------------------------------------------------------------
| DOCUMENTOS VEHICULO
|--------------------------------------------------------------------------
*/

            $this->crearDocumento(
                $vehiculo,
                'tarjeta_propiedad',
                $this->guardarArchivo(
                    $request->tarjeta_propiedad_archivo,
                    'tarjeta_propiedad',
                    $request->placa
                )
            );

            $this->crearDocumento(
                $vehiculo,
                'soat',
                $this->guardarArchivo(
                    $request->soat_archivo,
                    'soat',
                    $request->placa
                ),
                $request->soat_fecha_expedicion,
                $this->calcularVencimiento(
                    'soat',
                    $request->soat_fecha_expedicion
                )
            );

            $this->crearDocumento(
                $vehiculo,
                'rtm',
                $this->guardarArchivo(
                    $request->rtm_archivo,
                    'rtm',
                    $request->placa
                ),
                $request->rtm_fecha_expedicion,
                $this->calcularVencimiento(
                    'rtm',
                    $request->rtm_fecha_expedicion
                )
            );

            $this->crearDocumento(
                $vehiculo,
                'poliza',
                $this->guardarArchivo(
                    $request->poliza_archivo,
                    'poliza',
                    $request->placa
                ),
                $request->poliza_fecha_expedicion,
                $this->calcularVencimiento(
                    'poliza',
                    $request->poliza_fecha_expedicion
                )
            );


            /*
    |--------------------------------------------------------------------------
    | CONDUCTOR
    |--------------------------------------------------------------------------
    */

            $rutaFotoConductor = $this->guardarArchivo(
                $request->foto_conductor_archivo,
                'foto_conductor',
                $request->cedula_numero
            );

            $conductor = new Conductor();

            $conductor->vehiculo_id =
                $vehiculo->id;

            $conductor->nombres =
                $request->conductor_nombres;

            $conductor->apellidos =
                $request->conductor_apellidos;

            $conductor->cedula =
                $request->cedula_numero;

            $conductor->celular =
                $request->conductor_celular;

            $conductor->whatsapp =
                $request->conductor_whatsapp;

            $conductor->rh =
                $request->conductor_rh;

            $conductor->fecha_cumpleanos =
                $request->conductor_fecha_cumpleanos;

            $conductor->foto_conductor =
                $rutaFotoConductor;

            $conductor->camisa =
                $request->camisa;

            $conductor->pantalon =
                $request->pantalon;

            $conductor->botas =
                $request->botas;

            $conductor->activo =
                true;

            $conductor->fecha_inicio =
                now();

            $conductor->save();

            $this->crearDocumento(
                $conductor,
                'licencia_conduccion',
                $this->guardarArchivo(
                    $request->licencia_conduccion_archivo,
                    'licencia_conduccion',
                    $request->cedula_numero
                ),
                $request->licencia_conduccion_fecha_expedicion,
                $this->calcularVencimiento(
                    'licencia_conduccion',
                    $request->licencia_conduccion_fecha_expedicion,
                    $request->conductor_fecha_cumpleanos
                )
            );

            $this->crearDocumento(
                $conductor,
                'seguridad_social',
                $this->guardarArchivo(
                    $request->seguridad_social_archivo,
                    'seguridad_social',
                    $request->cedula_numero
                ),
                $request->seguridad_social_fecha_pago,
                $this->calcularVencimiento(
                    'seguridad_social',
                    $request->seguridad_social_fecha_pago
                )
            );

            $this->crearDocumento(
                $conductor,
                'arl',
                $this->guardarArchivo(
                    $request->arl_archivo,
                    'arl',
                    $request->cedula_numero
                ),
                $request->arl_fecha_pago,
                $this->calcularVencimiento(
                    'arl',
                    $request->arl_fecha_pago
                )
            );

            $this->crearDocumento(
                $conductor,
                'cedula_conductor',
                $this->guardarArchivo(
                    $request->cedula_archivo,
                    'cedula_conductor',
                    $request->cedula_numero
                ),
                $request->cedula_fecha_expedicion
            );

            /*
    |--------------------------------------------------------------------------
    | PROPIETARIO
    |--------------------------------------------------------------------------
    */

            $rutaFotoPropietario = $this->guardarArchivo(
                $request->foto_propietario_archivo,
                'foto_propietario',
                $request->propietario_cedula
            );

            $propietario = new Propietario();

            $propietario->vehiculo_id =
                $vehiculo->id;

            $propietario->nombres =
                $request->propietario_nombres;

            $propietario->apellidos =
                $request->propietario_apellidos;

            $propietario->cedula =
                $request->propietario_cedula;

            $propietario->lugar_expedicion =
                $request->propietario_lugar_expedicion;

            $propietario->email =
                $request->propietario_email;

            $propietario->rh =
                $request->propietario_rh;

            $propietario->fecha_cumpleanos =
                $request->propietario_fecha_cumpleanos;

            $propietario->celular =
                $request->propietario_celular;

            $propietario->whatsapp =
                $request->propietario_whatsapp;

            $propietario->foto_propietario =
                $rutaFotoPropietario;

            $propietario->activo =
                true;

            $propietario->fecha_inicio =
                now();

            $propietario->save();

            $this->crearDocumento(
                $propietario,
                'cedula_propietario',
                $this->guardarArchivo(
                    $request->cedula_propietario_archivo,
                    'cedula_propietario',
                    $request->propietario_cedula
                )
            );

            DB::commit();

            return redirect()
                ->route('vehiculos.index')
                ->with(
                    'success',
                    'Vehículo registrado correctamente'
                );
        } catch (\Throwable $e) {

            DB::rollBack();

            dd([
                'mensaje' => $e->getMessage(),
                'archivo' => $e->getFile(),
                'linea' => $e->getLine(),
            ]);
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(Vehiculo $vehiculo)
    {
        $vehiculo->load([

            'documentos',

            'conductor_activo.documentos',
            'conductor_activo.cedulaDocumento',

            'propietario_activo.documentos',

            'historialConductores',

            'historialPropietarios',

            'conductor_activo.auditorias',
            'propietario_activo.auditorias',
            'auditorias',

        ]);
  
        return Inertia::render(
            'Admin/Vehiculos/Show',
            [
                'vehiculo' => $vehiculo
            ]
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    private function guardarArchivo(
        $archivo,
        string $tipoDocumento,
        string $identificador
    ) {


        if (!$archivo) {

            return null;
        }

        $extension =
            strtolower(
                $archivo->getClientOriginalExtension()
            );

        $nombre =
            Str::slug($identificador, '-')
            . '-'
            . Str::slug($tipoDocumento, '-')
            . '-'
            . now()->format('YmdHis')
            . '.'
            . $extension;

        $ruta =
            public_path('documentos');

        if (!file_exists($ruta)) {

            mkdir(
                $ruta,
                0755,
                true
            );
        }

        $archivo->move(
            $ruta,
            $nombre
        );

        return
            'documentos/'
            . $nombre;
    }


    private function crearDocumento(
        $modelo,
        string $tipoDocumento,
        ?string $archivo,
        ?string $fechaExpedicion = null,
        ?string $fechaVencimiento = null,
        ?string $numeroDocumento = null
    ) {

        $modelo->documentos()->create([

            'tipo_documento' => $tipoDocumento,

            'numero_documento' => $numeroDocumento,

            'fecha_expedicion' => $fechaExpedicion,

            'fecha_vencimiento' => $fechaVencimiento,

            'archivo' => $archivo,

            'estado' => $archivo
                ? 'Actualizada'
                : 'faltante',

            'dias_alerta' => 30,

            'alerta_activa' => true,

            'activo' => true,

        ]);
    }
    private function calcularVencimiento(
        string $tipoDocumento,
        ?string $fechaExpedicion,
        ?string $fechaNacimiento = null
    ) {

        if (!$fechaExpedicion) {

            return null;
        }

        $fecha =
            Carbon::parse(
                $fechaExpedicion
            );

        switch ($tipoDocumento) {

            case 'soat':

            case 'rtm':

            case 'poliza':

                return $fecha
                    ->copy()
                    ->addYear();

            case 'licencia_conduccion':

                $edad =
                    Carbon::parse(
                        $fechaNacimiento
                    )->age;

                if ($edad >= 80) {

                    return null;
                }

                return $fecha
                    ->copy()
                    ->addYears(
                        $edad >= 60 ? 1 : 3
                    );

                /*
        |--------------------------------------------------------------------------
        | Se guarda la fecha ingresada.
        | El cálculo de fin de mes ya lo haces en index()
        |--------------------------------------------------------------------------
        */

            case 'seguridad_social':

            case 'arl':

                return $fecha
                    ->copy()
                    ->addMonth();

            default:

                return null;
        }
    }

    public function historialDocumentos()
    {
        return $this->morphMany(
            DocumentoHistorial::class,
            'documentable'
        )->latest('fecha_cambio');
    }
}
