<?php

use App\Http\Controllers\Api\ErpMobileController;
use Illuminate\Support\Facades\Route;

// Endpoint additive khusus Modul ERP native mobile.
// Tidak mengubah endpoint mobile yang sudah ada.
Route::middleware('api-token')->prefix('mobile/erp')->group(function () {
    Route::get('modules', [ErpMobileController::class, 'modules']);
    Route::get('guide', [ErpMobileController::class, 'guide']);
    Route::get('analytics', [ErpMobileController::class, 'analytics']);
    Route::get('{module}', [ErpMobileController::class, 'module']);
    Route::get('{module}/{page}', [ErpMobileController::class, 'page']);
    Route::get('{module}/{page}/{id}', [ErpMobileController::class, 'record'])->whereNumber('id');
});
