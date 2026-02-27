<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FiliereController;

//Route::get('/', [FiliereController::class, 'index']);

Route::resource('filieres', FiliereController::class);