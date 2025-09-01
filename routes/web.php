<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;

// Rutas base de Laravel Breeze
Route::view('/', 'welcome');

// Esta ruta redirigirá al dashboard correcto según el rol del usuario.
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'profesor') {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    // Ruta para el formulario de edición de perfil.
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    
    // Ruta para ver el perfil público de cualquier usuario.
    Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');

    // Ruta para ver el perfil del usuario autenticado (redirige a la ruta pública).
    Route::get('/profile', function () {
        return redirect()->route('profile.show', ['user' => auth()->id()]);
    })->name('profile');

    // Rutas protegidas solo para administradores (profesores)
    // Se elimina el middleware 'role:profesor' de la línea de la ruta
    Route::get('/admin/dashboard', [AdminController::class, 'showDashboard'])->name('admin.dashboard');

    Route::get('/admin/alumnos', [AdminController::class, 'verAlumnos'])->name('admin.alumnos');
});

require __DIR__.'/auth.php';