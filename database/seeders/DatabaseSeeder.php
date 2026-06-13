<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
        ]);

        $admin = User::firstOrCreate(
            [
                'email' => 'admin@grancargo.com.co',
            ],
            [
                'name' => 'Administrador General',
                'password' => bcrypt('Cambiar123*'),
            ]
        );

        $admin->assignRole(
            'Administrador General'
        );
    }
}
