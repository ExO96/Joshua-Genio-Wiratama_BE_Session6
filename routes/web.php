<?php

use App\Http\Controllers\PatientController;

Route::get('/', [PatientController::class, 'index']);

Route::get('/patients', [PatientController::class, 'index']);
Route::get('/patients/create', [PatientController::class, 'create']);
Route::post('/patients', [PatientController::class, 'store']);

Route::post('/patients/{id}/detail', [PatientController::class, 'storeDetail']);
Route::post('/patients/{id}/medical', [PatientController::class, 'storeMedical']);
