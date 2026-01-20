<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;

class HOAController extends Controller
{
    /**
     * Muestra la página principal con usuarios y publicaciones
     */
    public function index()
    {
        $users = User::all();
        $posts = Post::all();
        
        return view('hoa.index', compact('users', 'posts'));
    }

    /**
     * Muestra solo los usuarios
     */
    public function users()
    {
        $users = User::all();
        return view('hoa.users', compact('users'));
    }

    /**
     * Muestra solo las publicaciones
     */
    public function posts()
    {
        $posts = Post::all();
        return view('hoa.posts', compact('posts'));
    }
}
