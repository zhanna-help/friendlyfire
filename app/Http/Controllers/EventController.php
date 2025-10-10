<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::all();
        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
             'title' => 'required|string|max:255',
             'description' => 'nullable|string',
             'stream_url' => 'nullable|url',
             'date' => 'required|date',
             'option_a' => 'required|string',
             'option_b' => 'required|string',
             'option_c' => 'nullable|string',
             'deadline' => 'required|date',
        ]);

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
}