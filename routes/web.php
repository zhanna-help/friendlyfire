<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BetController;
use App\Models\Event;
use App\Models\Bet;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    $createdEvents = Event::where('creator_id', $user->id)->get();
    $bets = Bet::where('user_id', $user->id)->with('event')->get();
    
    return view('dashboard', [
        'user' => $user,
        'createdEvents' => $createdEvents,
        'bets' => $bets,
]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/create', [EventController::class, 'create'])->middleware('auth')->name('events.create');
Route::post('/events', [EventController::class, 'store'])->middleware('auth')->name('events.store');
Route::post('/bets', [BetController::class, 'store'])->name('bets.store')->middleware('auth');
Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');
Route::patch('/events/{id}/resolve', [EventController::class, 'resolve'])->name('events.resolve')->middleware('auth');

require __DIR__.'/auth.php';
