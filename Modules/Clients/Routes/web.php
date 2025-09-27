<?php

use Illuminate\Support\Facades\Route;
use Modules\Clients\Http\Controllers\ClientController;

Route::middleware(['auth'])->group(function () {
    // Rute CRUD pentru clienti
    Route::resource('clients', ClientController::class)->names('clients');
    
    // Export routes
    Route::get('/clients/export/pdf', [ClientController::class, 'exportPdf'])->name('clients.export.pdf');
    Route::get('/clients/export/excel', [ClientController::class, 'exportExcel'])->name('clients.export.excel');
    
    // API route pentru verificarea CNP în timp real
    Route::post('/clients/check-cnp', [ClientController::class, 'checkCnp'])->name('clients.check-cnp');
});
