<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear 5 usuarios
        $users = User::factory(5)->create();

        // Crear 3 publicaciones para cada usuario
        foreach ($users as $user) {
            Post::factory()->count(3)->create([
                'user_id' => $user->id
            ]);
        }

        // Crear un usuario admin de prueba
        $adminUser = User::factory()->create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'active' => true,
        ]);

        // Crear 3 publicaciones para el admin
        Post::factory()->count(3)->create([
            'user_id' => $adminUser->id
        ]);
    }
}
