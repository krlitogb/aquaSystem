<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Evita duplicados: solo crea el rol si no existe
        $roles = ['administrador', 'lector', 'cobrador', 'cliente'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        $this->command->info('Roles creados: ' . implode(', ', $roles));
    }
}
