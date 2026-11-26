<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GetController;
use App\Http\Controllers\DeleteController;
use App\Http\Controllers\PostController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
//GET
Route::get('/Doctor', [GetController::class, 'doctorget']);
Route::get('/Patient', [GetController::class, 'Patientget']);
Route::get('/Staff', [GetController::class, 'Staffget']);
Route::get('/Appointment', [GetController::class, 'Appointmentget']);
Route::get('/Billing', [GetController::class, 'Billingget']);
Route::get('/Treatment', [GetController::class, 'Treatmentget']);
Route::get('/Treatment_categories', [GetController::class, 'Treatmentcategoriesget']);
//DELETE
Route::delete('/Doctor/{id}', [DeleteController::class, 'doctorDelete']);
Route::delete('/Patient/{id}', [DeleteController::class, 'patientDelete']);
Route::delete('/Staff/{id}', [DeleteController::class, 'staffDelete']);
Route::delete('/Appointment/{id}', [DeleteController::class, 'appointmentDelete']);
Route::delete('/Billing/{id}', [DeleteController::class, 'billingDelete']);
Route::delete('/Treatment/{id}', [DeleteController::class, 'TreatmentDelete']);
Route::delete('/Treatment_categories/{id}', [DeleteController::class, 'TreatmentcategoriesDelete']);
//POST
Route::post('/Doctor', [PostController::class, 'doctorpost']);
Route::post('/Patient', [PostController::class, 'patientpost']);
Route::post('/Staff', [PostController::class, 'staffpost']);
Route::post('/Appointment', [PostController::class, 'appointmentpost']);
Route::post('/Billing', [PostController::class, 'billingpost']);
Route::post('/Treatment', [PostController::class, 'Treatmentpost']);
Route::post('/Treatment_categories', [PostController::class, 'Treatmentcategoriespost']);

