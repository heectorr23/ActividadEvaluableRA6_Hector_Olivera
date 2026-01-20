<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HOAController;

Route::get('/', [HOAController::class, 'index'])->name('hoa.index');
Route::get('/users', [HOAController::class, 'users'])->name('hoa.users');
Route::get('/posts', [HOAController::class, 'posts'])->name('hoa.posts');
