<?php

use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

// ===============================
//  Rutas publicas cliente
// ===============================
Route::prefix('clients')->name('public_clients.')->group(function () {
    Route::get('/form', [ClientController::class, 'create'])->name('form');
    Route::post('/form', [ClientController::class, 'store'])->name('store');
});

// ===== LOGIN =====
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.login');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';
require __DIR__ . '/portal.php';