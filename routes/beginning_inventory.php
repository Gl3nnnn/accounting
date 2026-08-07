<?php

use App\Http\Controllers\BeginningInventoryController;
use Illuminate\Support\Facades\Route;

Route::get('/beginning-inventory', [BeginningInventoryController::class, 'index'])->name('beginning-inventory.index');
Route::post('/beginning-inventory', [BeginningInventoryController::class, 'store'])->name('beginning-inventory.store');

