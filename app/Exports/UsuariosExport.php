<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsuariosExport implements
    FromCollection,
    WithHeadings
{
    public function collection()
    {
        return User::with('roles')
            ->orderBy('name')
            ->get()
            ->map(function ($user) {

                return [

                    'Nombre' => $user->name,

                    'Correo' => $user->email,

                    'Rol' => $user->roles->first()?->name,

                    'Estado' => $user->activo
                        ? 'Activo'
                        : 'Inactivo',

                    'Creado' => $user->created_at
                        ? $user->created_at->format('Y-m-d H:i')
                        : null,

                ];
            });
    }

    public function headings(): array
    {
        return [

            'Nombre',
            'Correo',
            'Rol',
            'Estado',
            'Fecha de Creación',

        ];
    }
}
