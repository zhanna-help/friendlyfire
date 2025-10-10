<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Bet;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::query();

        if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('sort')) {
            if ($request->sort === 'popular') {
                $query->orderByDesc('volume');
            } elseif ($request->sort === 'newest') {
                $query->orderByDesc('created_at');
            } elseif ($request->sort === 'oldest') {
                $query->orderBy('created_at');
            }
        }

        $events = $query->get();

        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function show($id)
    {
        $event = Event::findOrFail($id);
        $bets = Bet::where('event_id', $event->id)->with('user')->get();
        $volume = $bets->sum('amount');

        return view('events.show', compact('event', 'bets', 'volume'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
             'title' => 'required|string|max:255',
             'description' => 'nullable|string',
             'location' => 'required|string|max:255',
             'stream_url' => 'nullable|url',
             'date' => 'required|date',
             'option_a' => 'required|string',
             'option_b' => 'required|string',
             'option_c' => 'nullable|string',
             'deadline' => 'required|date',
        ]);
        $validated['creator_id'] = auth()->id();
        $validated['volume'] = 0;

        Event::create($validated);

        Event::create([
             'title' => $validated['title'],
             'description' => $validated['description'] ?? null,
             'stream_url' => $validated['stream_url'] ?? null,
             'option_a' => $validated['option_a'],
             'option_b' => $validated['option_b'],
             'option_c' => $validated['option_c'],
             'deadline' => $validated['deadline'],
             'creator_id' => auth()->id(),
             'status' => 'open',
             'volume' => 0,     
        ]);

        return redirect()->route('events.index')->with('success', 'Event created successfully!');
    }

    public function resolve(Request $request, $id)
    {
        $event = Event::findOrFail($id);

    // Только создатель может закрыть
    if ($event->creator_id !== auth()->id()) {
        abort(403);
    }

    $request->validate([
        'winner' => 'required|in:A,B,C'
    ]);

    $event->winner = $request->winner;
    $event->status = 'resolved';
    $event->save();

    // Получаем все ставки на это событие
    $bets = Bet::where('event_id', $event->id)->get();

    $totalVolume = $event->volume;

    // Ставки только на победивший вариант
    $winningBets = $bets->where('option', $request->winner);
    $totalWinning = $winningBets->sum('amount');

    // Распределяем монеты
    foreach ($winningBets as $bet) {
        $share = $bet->amount / $totalWinning;
        $winAmount = round($share * $totalVolume);

        $user = $bet->user;
        $user->coins += $winAmount;
        $user->save();
    }

    return redirect()->route('events.show', $event->id)->with('success', 'Winnings distributed!');
    }
}