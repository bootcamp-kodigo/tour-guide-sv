<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\ContactController;

Route::get('/destinos', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinos/{id}', [DestinationController::class, 'show'])->name('destinations.show');
Route::post('/contacto', [ContactController::class, 'store'])->name('contact.store');
