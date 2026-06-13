<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions', 'users')
            ->orderBy('name')
            ->get()
            ->map(function ($role) {

                return [

                    'id' => $role->id,

                    'name' => $role->name,

                    'usuarios' => $role->users->count(),

                    'permisos' => $role->permissions->count(),

                ];
            });

        return Inertia::render(
            'Admin/Roles/Index',
            [
                'roles' => $roles
            ]
        );
    }

    public function edit(Role $role)
    {
        $role->load('permissions');

        $permissions = Permission::orderBy('name')
            ->get()
            ->groupBy(function ($permission) {

                return explode(
                    '.',
                    $permission->name
                )[0];
            });

        return Inertia::render(
            'Admin/Roles/Edit',
            [

                'rol' => [

                    'id' => $role->id,

                    'name' => $role->name,

                    'permissions' => $role
                        ->permissions
                        ->pluck('name'),

                ],

                'permissions' => $permissions,

            ]
        );
    }

    public function update(
        Request $request,
        Role $role
    ) {
        $validated = $request->validate([

            'permissions' => [
                'array'
            ]

        ]);

        $role->syncPermissions(
            $validated['permissions'] ?? []
        );

        return redirect()
            ->route('roles.index')
            ->with(
                'success',
                'Permisos actualizados correctamente.'
            );
    }
}
