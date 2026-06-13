<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();

        $permissions = [

            // Dashboard
            'dashboard.ver',

            // Vehículos
            'vehiculos.ver',
            'vehiculos.crear',
            'vehiculos.editar',
            'vehiculos.eliminar',

            // Conductores
            'conductores.ver',
            'conductores.crear',
            'conductores.editar',
            'conductores.eliminar',

            // Propietarios
            'propietarios.ver',
            'propietarios.crear',
            'propietarios.editar',
            'propietarios.eliminar',

            // Documentos
            'documentos.ver',
            'documentos.crear',
            'documentos.editar',
            'documentos.eliminar',
            'documentos.renovar',

            // Auditorías
            'auditorias.ver',

            // Usuarios
            'usuarios.ver',
            'usuarios.crear',
            'usuarios.editar',
            'usuarios.eliminar',

            // Roles
            'roles.ver',
            'roles.crear',
            'roles.editar',
            'roles.eliminar',

            // Programaciones
            'programaciones.ver',
            'programaciones.crear',
            'programaciones.editar',
            'programaciones.cancelar',

            // Operación
            'despacho.registrar',
            'recepcion.registrar',
        ];

        foreach ($permissions as $permission) {

            Permission::firstOrCreate([
                'name' => $permission
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | ROLES
        |--------------------------------------------------------------------------
        */

        $admin = Role::firstOrCreate([
            'name' => 'Administrador General'
        ]);

        $programador = Role::firstOrCreate([
            'name' => 'Gestor de Flota'
        ]);
        $programador = Role::firstOrCreate([
            'name' => 'Programador de Rutas'
        ]);

        $despacho = Role::firstOrCreate([
            'name' => 'Operador Despacho'
        ]);

        $recepcion = Role::firstOrCreate([
            'name' => 'Operador Recepción'
        ]);

        $conductor = Role::firstOrCreate([
            'name' => 'Conductor'
        ]);

        $propietario = Role::firstOrCreate([
            'name' => 'Propietario'
        ]);

        /*
        |--------------------------------------------------------------------------
        | ASIGNACIÓN DE PERMISOS
        |--------------------------------------------------------------------------
        */

        $admin->givePermissionTo(
            Permission::all()
        );

        $programador->givePermissionTo([
            'dashboard.ver',

            'vehiculos.ver',
            'vehiculos.crear',
            'vehiculos.editar',

            'conductores.ver',
            'conductores.crear',
            'conductores.editar',

            'propietarios.ver',
            'propietarios.crear',
            'propietarios.editar',

            'documentos.ver',
            'documentos.crear',
            'documentos.editar',
            'documentos.renovar',

            'programaciones.ver',
            'programaciones.crear',
            'programaciones.editar',
        ]);

        $despacho->givePermissionTo([
            'dashboard.ver',
            'programaciones.ver',
            'despacho.registrar',
        ]);

        $recepcion->givePermissionTo([
            'dashboard.ver',
            'programaciones.ver',
            'recepcion.registrar',
        ]);

        $conductor->givePermissionTo([
            'dashboard.ver',
        ]);

        $propietario->givePermissionTo([
            'dashboard.ver',
        ]);
    }


}
