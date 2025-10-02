<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BetController;

Route::get('/', function () {
    return view('welcome');
});
//
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
Route::post('/events', [EventController::class, 'store'])->name('events.store');
//
Route::get('/events/{event}/bet', [BetController::class, 'create'])->name('bets.create');
Route::post('/events/{event}/bet', [BetController::class, 'store'])->name('bets.store');
