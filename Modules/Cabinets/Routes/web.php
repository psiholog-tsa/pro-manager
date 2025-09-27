<?php

use Illuminate\Support\Facades\Route;
use Modules\Cabinets\Http\Controllers\CabinetController;

Route::middleware(['auth'])->group(function () {
    // Rute pentru lista cabinetelor (doar SuperAdmin)
    Route::get('/cabinets', [CabinetController::class, 'index'])->name('cabinets.index');
    Route::get('/cabinets/create', [CabinetController::class, 'create'])->name('cabinets.create');
    Route::post('/cabinets', [CabinetController::class, 'store'])->name('cabinets.store');
    Route::get('/cabinets/{cabinet}', [CabinetController::class, 'show'])->name('cabinets.show');
    Route::get('/cabinets/{cabinet}/edit', [CabinetController::class, 'edit'])->name('cabinets.edit');
    Route::put('/cabinets/{cabinet}', [CabinetController::class, 'update'])->name('cabinets.update');
    Route::delete('/cabinets/{cabinet}', [CabinetController::class, 'destroy'])->name('cabinets.destroy');
    
    // Rute pentru gestionarea cabinetului
    Route::prefix('cabinet')->name('cabinet.')->group(function () {
        Route::get('/settings', [CabinetController::class, 'settings'])->name('settings');
        Route::put('/settings', [CabinetController::class, 'updateSettings'])->name('update-settings');
        Route::get('/users', [CabinetController::class, 'users'])->name('users');
        Route::get('/users/create', [CabinetController::class, 'createUser'])->name('users.create');
        Route::post('/users', [CabinetController::class, 'storeUser'])->name('users.store');
        Route::get('/users/{user}/edit', [CabinetController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{user}', [CabinetController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [CabinetController::class, 'destroyUser'])->name('users.destroy');
        Route::get('/statistics', [CabinetController::class, 'statistics'])->name('statistics');
    });
    
    // Rute pentru profil utilizator
    Route::get('/profile', [CabinetController::class, 'profile'])->name('profile');
    Route::put('/profile', [CabinetController::class, 'updateProfile'])->name('profile.update');
    
    // Export routes
    Route::get('/cabinets/export/pdf', [CabinetController::class, 'exportPdf'])->name('cabinets.export.pdf');
    Route::get('/cabinets/export/excel', [CabinetController::class, 'exportExcel'])->name('cabinets.export.excel');
});
