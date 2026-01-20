<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto HOA - Publicaciones</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px; 
            background-color: #f5f5f5;
        }
        h1 { color: #333; }
        .nav {
            background-color: #333;
            padding: 10px;
            margin-bottom: 20px;
        }
        .nav a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
            padding: 5px 10px;
        }
        .nav a:hover {
            background-color: #555;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            background-color: white;
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 10px; 
            text-align: left; 
        }
        th { 
            background-color: #2196F3; 
            color: white; 
        }
        tr:hover { background-color: #f5f5f5; }
        .excerpt {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <div class="nav">
        <a href="{{ route('hoa.index') }}">Inicio</a>
        <a href="{{ route('hoa.users') }}">Usuarios</a>
        <a href="{{ route('hoa.posts') }}">Publicaciones</a>
    </div>

    <h1>Lista de Publicaciones - HOA</h1>
    <p>Total de publicaciones: <strong>{{ $posts->count() }}</strong></p>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User ID</th>
                <th>Título</th>
                <th>Extracto</th>
                <th>Categoría</th>
                <th>Vistas</th>
                <th>Publicado</th>
                <th>Fecha Publicación</th>
                <th>Fecha Creación</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
            <tr>
                <td>{{ $post->id }}</td>
                <td>{{ $post->user_id }}</td>
                <td>{{ $post->title }}</td>
                <td class="excerpt">{{ $post->excerpt }}</td>
                <td>{{ $post->category }}</td>
                <td>{{ $post->views }}</td>
                <td>{{ $post->is_published ? 'Sí' : 'No' }}</td>
                <td>{{ $post->published_at ? $post->published_at->format('d/m/Y H:i') : '-' }}</td>
                <td>{{ $post->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
