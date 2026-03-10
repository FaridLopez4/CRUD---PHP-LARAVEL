<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExpedienteController;


Route::get('/', function () {
    return view('welcome');
});
Route::resource('expedientes', ExpedienteController::class);
