<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')
            ->orderBy('name')
            ->get()
            ->map(function ($user) {

                return [

                    'id' => $user->id,

                    'name' => $user->name,

                    'email' => $user->email,

                    'activo' => $user->activo,

                    'rol' => $user->roles->first()?->name,

                ];
            });

        return Inertia::render(
            'Admin/Usuarios/Index',
            [
                'usuarios' => $users
            ]
        );
    }

    public function create()
    {
        return Inertia::render(
            'Admin/Usuarios/Create',
            [
                'roles' => Role::orderBy('name')->get()
            ]
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'email' => [
                'required',
                'email',
                'unique:users,email'
            ],

            'password' => [
                'required',
                Password::default()
            ],

            'rol' => [
                'required',
                'exists:roles,name'
            ],

            'activo' => [
                'boolean'
            ]

        ]);

        $user = User::create([

            'name' => $validated['name'],

            'email' => $validated['email'],

            'password' => bcrypt(
                $validated['password']
            ),

            'activo' => $validated['activo'] ?? true,

        ]);

        $user->assignRole(
            $validated['rol']
        );

        return redirect()
            ->route('usuarios.index')
            ->with(
                'success',
                'Usuario creado correctamente.'
            );
    }

    public function edit(User $user)
    {
        $user->load('roles');

        return Inertia::render(
            'Admin/Usuarios/Edit',
            [

                'usuario' => [

                    'id' => $user->id,

                    'name' => $user->name,

                    'email' => $user->email,

                    'activo' => $user->activo,

                    'rol' => $user->roles->first()?->name,

                ],

                'roles' => Role::orderBy('name')->get()

            ]
        );
    }

    public function update(
        Request $request,
        User $user
    ) {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'email' => [
                'required',
                'email',
                'unique:users,email,' . $user->id
            ],

            'rol' => [
                'required',
                'exists:roles,name'
            ],

            'activo' => [
                'boolean'
            ]

        ]);

        $user->update([

            'name' => $validated['name'],

            'email' => $validated['email'],

            'activo' => $validated['activo'] ?? false,

        ]);

        $user->syncRoles([
            $validated['rol']
        ]);

        return redirect()
            ->route('usuarios.index')
            ->with(
                'success',
                'Usuario actualizado correctamente.'
            );
    }
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {

            return back()->with(
                'error',
                'No puedes desactivar tu propio usuario.'
            );
        }

        $user->update([
            'activo' => false
        ]);

        return back()->with(
            'success',
            'Usuario desactivado correctamente.'
        );
    }
}
