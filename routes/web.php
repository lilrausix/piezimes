<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PiezimeController;

Route::get('/', [PiezimeController::class, 'index']);
Route::post('/piezimes', [PiezimeController::class, 'store'])->name('piezimes.store');
Route::put('/piezimes/{id}', [PiezimeController::class, 'update'])->name('piezimes.update');
