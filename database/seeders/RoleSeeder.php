use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Usar mayúsculas o minúsculas según el caso real en tu base de datos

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
