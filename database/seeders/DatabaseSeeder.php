<?php

namespace Database\Seeders;

use App\Models\Neighborhood;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user = User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@agua.com',
            'password' => bcrypt('12345678'),
        ]);


        $this->call([
            RolePermissionSeeder::class,
            RateCategorySeeder::class,
        ]);

        User::create(['name' => 'Ana López', 'email' => 'ana@agua.com', 'password' => bcrypt('password123')])->assignRole('cliente');
        User::create(['name' => 'Luis Rojas', 'email' => 'luis@agua.com', 'password' => bcrypt('password123')])->assignRole('cliente');
        User::create(['name' => 'Carlos Giménez', 'email' => 'carlos@agua.com', 'password' => bcrypt('password123')])->assignRole('cliente');
        User::create(['name' => 'Sady Paredez', 'email' => 'sady@agua.com', 'password' => bcrypt('password123')])->assignRole('cliente');

        Zone::create(['name' => 'Zona Oeste']);
        Neighborhood::create(['name' => 'Barrio Centro', 'zone_id' => 1]);
        $user->assignRole('administrador');
    }
}
