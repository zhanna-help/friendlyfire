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
            'title' => 'required',
            'option_a' => 'required',
            'option_b' => 'required',
            'deadline' => 'required|date',
        ]);

        Event::create([
            'title' => $request->title,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'creator_id' => 1, // пока просто тестовый юзер
            'deadline' => $request->deadline,
        ]);

        return redirect()->route('events.index');
    }
}