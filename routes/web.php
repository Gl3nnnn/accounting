<?php

use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\GlAccountController;
use App\Http\Controllers\JournalHController;
use App\Http\Controllers\JournalDController;

Route::get('/gl-accounts', [GlAccountController::class, 'index']);
Route::get('/gl-accounts/create', [GlAccountController::class, 'create']);
Route::post('/gl-accounts', [GlAccountController::class, 'store']);
Route::get('/gl-accounts/{id}/edit', [GlAccountController::class, 'edit']);
Route::put('/gl-accounts/{id}', [GlAccountController::class, 'update']);
Route::delete('/gl-accounts/{id}', [GlAccountController::class, 'destroy']);

Route::get('/journal-h', [JournalHController::class, 'index']);
Route::get('/journal-h/create', [JournalHController::class, 'create']);
Route::post('/journal-h', [JournalHController::class, 'store']);
Route::get('/journal-h/{id}/edit', [JournalHController::class, 'edit']);
Route::put('/journal-h/{id}', [JournalHController::class, 'update']);
Route::delete('/journal-h/{id}', [JournalHController::class, 'destroy']);

// Inline CRUD for journal_d
Route::post('/journal-d/upsert', [JournalDController::class, 'upsert']);
Route::delete('/journal-d/{id}', [JournalDController::class, 'destroy']);

// Bank Accounts
require __DIR__ . '/bank_accounts_routes.php';

// Bank Reconciliation
require __DIR__ . '/bank_recon_routes.php';






