<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;

Route::get('/', [EventController::class, 'index']); // Ruta principală
Route::resource('events', EventController::class);   // CRUD complet pentru evenimente