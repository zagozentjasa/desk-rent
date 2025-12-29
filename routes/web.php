<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;

Route::get('/dashboard', [ReservationController::class, 'index'])
    ->name('dashboard');

Route::post('/reservations', [ReservationController::class, 'store'])
    ->name('reservations.store');

Route::get('/reservation-success/{reservation}', [ReservationController::class, 'success'])
    ->name('reservation.success');

Route::get('/reservations', [ReservationController::class, 'list'])
    ->name('reservations.list');

Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])
    ->name('reservations.destroy');
