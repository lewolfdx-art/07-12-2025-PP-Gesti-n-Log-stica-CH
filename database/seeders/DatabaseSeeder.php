<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        if (!Role::where('name', 'Admin')->exists()) {
            Role::create(['name' => 'Admin']);
        }

        if (!Role::where('name', 'Empleado')->exists()) {
            Role::create(['name' => 'Empleado']);
        }

        if (!Role::where('name', 'Cliente')->exists()) {
            Role::create(['name' => 'Cliente']);
        }
    }
}
