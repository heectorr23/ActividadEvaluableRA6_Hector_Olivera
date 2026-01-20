<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto HOA - Usuarios</title>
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
            background-color: #4CAF50; 
            color: white; 
        }
        tr:hover { background-color: #f5f5f5; }
    </style>
</head>
<body>
    <div class="nav">
        <a href="{{ route('hoa.index') }}">Inicio</a>
        <a href="{{ route('hoa.users') }}">Usuarios</a>
        <a href="{{ route('hoa.posts') }}">Publicaciones</a>
    </div>

    <h1>Lista de Usuarios - HOA</h1>
    <p>Total de usuarios: <strong>{{ $users->count() }}</strong></p>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Username</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Activo</th>
                <th>Email Verificado</th>
                <th>Fecha Creación</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role }}</td>
                <td>{{ $user->active ? 'Sí' : 'No' }}</td>
                <td>{{ $user->email_verified_at ? 'Sí' : 'No' }}</td>
                <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
