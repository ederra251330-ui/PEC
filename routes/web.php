<?php

use App\Http\Controllers\ReforestacionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ReforestacionController::class, 'index'])->name('reforestacion.index');
Route::get('/reforestacion', [ReforestacionController::class, 'index']);