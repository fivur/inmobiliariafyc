<?php

namespace Database\Seeders;

use App\Models\Role; // Asegúrate de importar el modelo Role
use App\Models\User;
use Illuminate\Database\Seeder;

class RoleUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Obtener un usuario existente (usualmente el primer usuario o uno con el que quieras trabajar)
        $user = User::first(); // Aquí puedes cambiar la lógica si tienes un usuario específico

        // Obtener el rol admin
        $adminRole = Role::where('name', 'admin')->first();

        // Asignar el rol al usuario
        if ($user && $adminRole) {
            $user->roles()->attach($adminRole); // Asigna el rol al usuario
        }

        // Puedes asignar otros roles a otros usuarios de la siguiente manera
        $user2 = User::skip(1)->first(); // Tomamos el segundo usuario
        $user2Role = Role::where('name', 'user')->first(); // Asignamos el rol 'user'

        if ($user2 && $user2Role) {
            $user2->roles()->attach($user2Role); // Asigna el rol al segundo usuario
        }
    }
}
