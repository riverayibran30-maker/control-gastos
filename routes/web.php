<?php

use App\Http\Controllers\GastoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/gastos');
Route::resource('gastos', GastoController::class);