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
        $request->validate([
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
             'title' => $request->title,
             'description' => $request->description,
             'stream_url' => $request->stream_url,
             'option_a' => $request->option_a,
             'option_b' => $request->option_b,
             'option_c' => $request->option_c,
             'deadline' => $request->deadline,
             'creator_id' => auth()->id(), // динамически привязываем пользователя
             'status' => 'open',
        ]);

        return redirect()->route('events.index')->with('success', 'Event created successfully!');
    }
}