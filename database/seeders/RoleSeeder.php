<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;  // Importa el modelo Role


class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          // Crear roles en la tabla 'roles'
          Role::create([
            'name' => 'admin', // Nombre del rol
            'description' => 'Administrador del sistema', // Descripción del rol
        ]);

        Role::create([
            'name' => 'user', // Nombre del rol
            'description' => 'Usuario común', // Descripción del rol
        ]);
    }
}
