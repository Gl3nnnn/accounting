<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BankReconController;

Route::get('/bank-recon', [BankReconController::class, 'index']);
Route::get('/bank-recon/create', [BankReconController::class, 'create']);
Route::post('/bank-recon', [BankReconController::class, 'store']);
Route::get('/bank-recon/edit', [BankReconController::class, 'editRedirect']);
Route::get('/bank-recon/{id}/edit', [BankReconController::class, 'edit']);
Route::put('/bank-recon/{id}', [BankReconController::class, 'update']);
Route::delete('/bank-recon/{id}', [BankReconController::class, 'destroy']);

