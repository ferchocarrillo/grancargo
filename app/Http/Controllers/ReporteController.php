<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\VehiculosExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsuariosExport;


class ReporteController extends Controller
{
    public function exportar(
        Request $request
    ) {
        //dd($request->all());
    
        return Excel::download(

            new VehiculosExport(
                $request->all()
            ),

            'vehiculos.xlsx'

        );
    }
    public function exportarUsuarios()
    {
        return Excel::download(

            new UsuariosExport(),

            'usuarios.xlsx'

        );
    }
}
