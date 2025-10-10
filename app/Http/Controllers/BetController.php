<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bet;
use Illuminate\Support\Facades\Auth;

class BetController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'event_id' => 'required|exists:events,id',
        'option' => 'required|in:A,B,C',
        'amount' => 'required|integer|min:1',
    ]);

    $user = auth()->user();

    if ($user->coins < $request->amount) {
        return back()->with('error', 'Not enough coins');
    }

    // Списываем монеты
    $user->coins -= $request->amount;
    $user->save();

    // Сохраняем ставку
    Bet::create([
        'user_id' => $user->id,
        'event_id' => $request->event_id,
        'option' => $request->option,
        'amount' => $request->amount,
    ]);

    $event = \App\Models\Event::find($request->event_id);
    $event->volume += $request->amount;
    $event->save();

    return back()->with('success', 'Your bet has been placed!');
}
    //
}
