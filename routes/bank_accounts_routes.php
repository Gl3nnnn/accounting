<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BankAccountController;

Route::get('/bank-accounts', [BankAccountController::class, 'index']);
Route::get('/bank-accounts/create', [BankAccountController::class, 'create']);
Route::post('/bank-accounts', [BankAccountController::class, 'store']);
Route::get('/bank-accounts/{id}', [BankAccountController::class, 'details']);
Route::get('/bank-accounts/{id}/edit', [BankAccountController::class, 'edit']);
Route::put('/bank-accounts/{id}', [BankAccountController::class, 'update']);

Route::delete('/bank-accounts/{id}', [BankAccountController::class, 'destroy']);

