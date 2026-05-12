<?php

use App\Models\User;
use App\Models\UserService;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PreRegistrationController;
use App\Http\Controllers\Admin\PendingController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\AdminClientController;
use App\Http\Controllers\Admin\DiscardedController;
use App\Http\Controllers\ProfileController;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;

// ===============================================================
//  RUTAS PROTEGIDAS — middleware: auth + admin
// ===============================================================
Route::middleware(['auth', 'admin'])->group(function () {

    // ===========================================================
    //  DASHBOARD
    // ===========================================================
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ===========================================================
    //  PREINSCRITOS
    //  Prefijo: /pre registration
    //  Nombre:  pre registration.*
    // ===========================================================
    Route::prefix('preregistration')->name('preregistration.')->group(function () {
        Route::get('/',              [PreRegistrationController::class, 'index'])->name('index');
        Route::get('/create',        [PreRegistrationController::class, 'create'])->name('create');
        Route::post('/',             [PreRegistrationController::class, 'store'])->name('store');
        Route::get('/{id}/edit',     [PreRegistrationController::class, 'edit'])->name('edit');
        Route::put('/{id}',          [PreRegistrationController::class, 'update'])->name('update');
        Route::delete('/{id}',       [PreRegistrationController::class, 'destroy'])->name('destroy');
        // Solo cajera — subir documentos
        Route::get('/{id}/upload',   [PreRegistrationController::class, 'upload'])->name('upload');
        Route::post('/{id}/upload',  [PreRegistrationController::class, 'uploadStore'])->name('upload_store');
    });

    // ===========================================================
    //  PENDIENTES
    //  Prefijo: /pending
    //  Nombre:  pending.*
    // ===========================================================
    Route::prefix('pending')->name('pending.')->group(function () {
        Route::get('/',              [PendingController::class, 'index'])->name('index');
        Route::get('/create',        [PendingController::class, 'create'])->name('create');
        Route::post('/',             [PendingController::class, 'store'])->name('store');

        // Vista cajera/admin — editar datos del cliente y servicio
        Route::get('/{id}/edit',          [PendingController::class, 'edit'])->name('edit');
        Route::put('/{id}/update-client', [PendingController::class, 'updateClient'])->name('update_client');

        // Vista técnico/admin — revisar solicitud, técnicos, equipos
        Route::get('/{id}/review',         [PendingController::class, 'review'])->name('review');
        Route::put('/{id}/update-review',  [PendingController::class, 'updateReview'])->name('update_review');

        Route::delete('/{id}', [PendingController::class, 'destroy'])->name('destroy');

        // Habilitar acceso al portal del cliente
        Route::post('/{id}/enable-portal',   [PendingController::class, 'enablePortal'])->name('enable_portal');

        // Limpiar firma del contrato
        Route::post('/{id}/clear-signature', [PendingController::class, 'clearSignature'])->name('clear_signature');

        // Restablecer contraseña del cliente
        Route::post('/{id}/reset-password',  [PendingController::class, 'resetPassword'])->name('reset_password');
    });

    // ===========================================================
    //  CLIENTES ACTIVOS
    //  Prefijo: /clients
    //  Nombre:  clients.*
    // ===========================================================
    Route::prefix('clients')->name('clients.')->group(function () {
        Route::get('/',                      [AdminClientController::class, 'index'])->name('index');
        Route::get('/{id}/edit',             [AdminClientController::class, 'edit'])->name('edit');
        Route::put('/{id}',                  [AdminClientController::class, 'update'])->name('update');
        Route::get('/{id}/review',           [AdminClientController::class, 'review'])->name('review');
        Route::post('/{id}/request',         [AdminClientController::class, 'createRequest'])->name('request');
        Route::delete('/{id}',               [AdminClientController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/clear-signature', [AdminClientController::class, 'clearSignature'])->name('clear_signature');
        Route::post('/{id}/reset-password',  [AdminClientController::class, 'resetPassword'])->name('reset_password');
    });
    // ===========================================================
    //  DESCARTADOS
    //  Prefijo: /discarded
    //  Nombre:  discarded.*
    // ===========================================================
    Route::get('/discarded', [DiscardedController::class, 'index'])->name('discarded.index');

    // ===========================================================
    //  REPORTES
    //  Prefijo: /reports
    //  Nombre:  reports.*
    // ===========================================================
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // ===========================================================
    //  PERFIL DE USUARIO
    //  Nombre:  profile.*
    // ===========================================================
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===============================================================
//  RUTAS DE DOCUMENTOS — PDF / Imágenes con firma temporal
//  Accesibles solo con URL firmada (30 segundos)
// ===============================================================

// Documento de identidad del cliente
Route::get('/clientes/{user}/documento', function (User $user) {
    if (!auth()->check()) abort(403);
    if (!request()->hasValidSignature()) abort(403);
    if (!$user->document_file || !Storage::disk('local')->exists($user->document_file)) abort(404);

    return new Response(Storage::disk('local')->get($user->document_file), 200, [
        'Content-Type'        => Storage::disk('local')->mimeType($user->document_file),
        'Content-Disposition' => 'inline; filename="' . basename($user->document_file) . '"',
    ]);
})->name('clients.document.view');

// Cuenta de servicios del cliente
Route::get('/clientes/{userService}/servicio', function (UserService $userService) {
    if (!auth()->check()) abort(403);
    if (!request()->hasValidSignature()) abort(403);
    if (!$userService->service_file || !Storage::disk('local')->exists($userService->service_file)) abort(404);

    return new Response(Storage::disk('local')->get($userService->service_file), 200, [
        'Content-Type'        => Storage::disk('local')->mimeType($userService->service_file),
        'Content-Disposition' => 'inline; filename="' . basename($userService->service_file) . '"',
    ]);
})->name('clients.service_file.view');
