<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "\n=== USUARIOS CREADOS ===\n\n";

$users = App\Models\User::all();
foreach ($users as $user) {
    echo "ID: {$user->id}\n";
    echo "Nombre: {$user->name}\n";
    echo "Username: {$user->username}\n";
    echo "Email: {$user->email}\n";
    echo "Role: {$user->role}\n";
    echo "Activo: " . ($user->active ? 'Sí' : 'No') . "\n";
    echo "Publicaciones: {$user->posts->count()}\n";
    echo "---\n";
}

echo "\n=== TOTAL DE REGISTROS ===\n";
echo "Usuarios: " . App\Models\User::count() . "\n";
echo "Publicaciones: " . App\Models\Post::count() . "\n";

echo "\n=== EJEMPLOS DE PUBLICACIONES ===\n\n";

$posts = App\Models\Post::with('user')->take(5)->get();
foreach ($posts as $post) {
    echo "Título: {$post->title}\n";
    echo "Autor: {$post->user->name}\n";
    echo "Categoría: {$post->category}\n";
    echo "Vistas: {$post->views}\n";
    echo "Publicado: " . ($post->is_published ? 'Sí' : 'No') . "\n";
    echo "---\n";
}
