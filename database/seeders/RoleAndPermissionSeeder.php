<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiar la caché de permisos de Spatie
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Crear Permisos para la API REST de Pimos
        Permission::create(['name' => 'products.index']);
        Permission::create(['name' => 'products.create']);
        Permission::create(['name' => 'products.edit']);
        Permission::create(['name' => 'products.destroy']);

        // 2. Crear Roles y asignar permisos correspondientes
        $adminRole = Role::create(['name' => 'Administrador']);
        $adminRole->givePermissionTo(Permission::all()); // El admin tiene control total

        $clientRole = Role::create(['name' => 'Cliente']);
        $clientRole->givePermissionTo(['products.index']); // El cliente solo puede ver el menú

        // 3. Crear un usuario de prueba (Administrador) y asignarle el rol
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@pimos.com'],
            [
                'name' => 'Administrador Pimos',
                'password' => Hash::make('password123')
            ]
        );
        $adminUser->assignRole('Administrador');

        // 4. Crear un usuario de prueba (Cliente) y asignarle el rol
        $clientUser = User::firstOrCreate(
            ['email' => 'cliente@pimos.com'],
            [
                'name' => 'Cliente',
                'password' => Hash::make('password123')
            ]
        );
        $clientUser->assignRole('Cliente');
    }
}
