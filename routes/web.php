<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;

// Ruta pública inicial (podría ser una landing page, por ahora redirige al login)
Route::get('/', function () {
    return redirect()->route('login');
});

// Redirección inteligente post-login
Route::get('/dashboard', function () {
    // Si el usuario tiene is_admin = 1 (tu equipo)
    if (auth()->user()->is_admin) {
        return redirect()->route('admin.agenda'); 
    }
    // Si es un cliente normal (is_admin = 0)
    return redirect()->route('client.citas'); 
})->middleware(['auth', 'verified'])->name('dashboard');

// Bloque de rutas protegidas (solo usuarios logueados)
Route::middleware('auth')->group(function () {
    
    // --- RUTAS PARA CLIENTES ---
    Route::get('/mis-citas', [AppointmentController::class, 'indexClient'])->name('client.citas');
    Route::get('/agendar', [AppointmentController::class, 'create'])->name('client.agendar');
    Route::post('/agendar', [AppointmentController::class, 'store'])->name('client.store');
    
    // --- RUTAS PARA ADMINISTRADORES / TÉCNICOS ---
    // Nota: Más adelante le agregaremos un middleware estricto de admin a este grupo
    Route::get('/agenda-general', [AppointmentController::class, 'indexAdmin'])->name('admin.agenda');
    Route::get('/citas/{id}/editar', [AppointmentController::class, 'edit'])->name('admin.edit');
    Route::put('/citas/{id}', [AppointmentController::class, 'update'])->name('admin.update');
    
    // Generación del PDF
    Route::get('/citas/reporte-pdf', [AppointmentController::class, 'generatePdf'])->name('citas.pdf');

    // Rutas de perfil que genera Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
