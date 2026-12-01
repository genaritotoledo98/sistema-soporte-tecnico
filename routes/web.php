<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupportTicketController;
use Illuminate\Support\Facades\Route;

// Página principal
Route::get('/', function () {
    return redirect()->route('tickets.index');
});

// Panel de usuario
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return redirect()->route('tickets.index');
    })->name('dashboard');


    // Panel del administrador
    Route::middleware(['admin'])->group(function () {

        Route::get('/admin/solicitudes', [SupportTicketController::class, 'adminIndex'])
            ->name('admin.tickets.index');

        Route::patch('/admin/solicitudes/{ticket}/estado', [SupportTicketController::class, 'updateStatus'])
            ->name('admin.tickets.updateStatus');

    });


    // Solicitudes de soporte técnico
    Route::get('/mis-solicitudes', [SupportTicketController::class, 'index'])
        ->name('tickets.index');

    Route::get('/nueva-solicitud', [SupportTicketController::class, 'create'])
        ->name('tickets.create');

    Route::post('/solicitudes', [SupportTicketController::class, 'store'])
        ->name('tickets.store');

        // Editar una solicitud
Route::get('/solicitudes/{ticket}/editar', [SupportTicketController::class, 'edit'])
    ->name('tickets.edit');

// Actualizar una solicitud
Route::put('/solicitudes/{ticket}', [SupportTicketController::class, 'update'])
    ->name('tickets.update');

// Eliminar una solicitud
Route::delete('/solicitudes/{ticket}', [SupportTicketController::class, 'destroy'])
    ->name('tickets.destroy');

    // Perfil del usuario
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
