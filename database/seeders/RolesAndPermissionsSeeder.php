<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Crea roles solo si no existen
        if (!Role::where('name', 'admin')->exists()) {
            Role::create(['name' => 'admin']);
        }

        if (!Role::where('name', 'empleado')->exists()) {
            Role::create(['name' => 'empleado']);
        }

        if (!Role::where('name', 'cliente')->exists()) {
            Role::create(['name' => 'cliente']);
        }

        // Puedes hacer lo mismo con permisos si los estás creando
        // if (!Permission::where('name', 'ver pagos')->exists()) {
        //     Permission::create(['name' => 'ver pagos']);
        // }
    }
}
