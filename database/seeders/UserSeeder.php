<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Asegura que el rol Admin exista
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);

        // Elimina cualquier usuario existente con el mismo correo
        $existingUser = User::where('email', '72638273@continental.edu.pe')->first();
        if ($existingUser) {
            $existingUser->delete();
        }

        // Crea el nuevo usuario
        $andrew = User::create([
            'name' => 'Andrew Vega Reyes',
            'email' => '72638273@continental.edu.pe',
            'password' => bcrypt('Sistemas@Conti'),
        ]);

        // Asigna el rol
        $andrew->assignRole($adminRole);
    }
}
