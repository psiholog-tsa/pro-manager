<?php

use Illuminate\Support\Facades\Route;
use Modules\AvizeWorkSec\Http\Controllers\AvizeWorkSecController;

Route::middleware(['auth'])->group(function () {
    Route::resource('avizeworksec', AvizeWorkSecController::class)->names('avizeworksec');
    
    // Export routes
    Route::get('/avizeworksec/export/pdf', [AvizeWorkSecController::class, 'exportPdf'])->name('avizeworksec.export.pdf');
    Route::get('/avizeworksec/export/excel', [AvizeWorkSecController::class, 'exportExcel'])->name('avizeworksec.export.excel');
});
