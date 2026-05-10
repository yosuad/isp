<?php

use App\Http\Controllers\Portal\ClientPortalController;
use Illuminate\Support\Facades\Route;

// ===============================
//  RUTAS SIN RESTRICCION DE CONTRATO
// ===============================
Route::prefix('portal')->name('portal.')->middleware(['auth'])->group(function () {
    Route::get('/contrato', [ClientPortalController::class, 'contract'])->name('contract');
    Route::post('/contrato', [ClientPortalController::class, 'sign'])->name('contract.sign');
});

// ===============================
//  RUTAS CON RESTRICCION DE CONTRATO FIRMADO
// ===============================
Route::prefix('portal')->name('portal.')->middleware(['auth', 'contract.signed'])->group(function () {
    Route::get('/', [ClientPortalController::class, 'index'])->name('index');
    Route::get('/password', [ClientPortalController::class, 'password'])->name('password');
    Route::put('/password', [ClientPortalController::class, 'updatePassword'])->name('password.update');
});

// ===============================
//  Redirect clientes a portal
// ===============================
Route::fallback(function () {
    if (auth()->check() && auth()->user()->hasRole('Cliente')) {
        return redirect()->route('portal.contract');
    }
    return redirect('/');
});