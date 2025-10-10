@extends('layouts.app')

@section('content')
    <h1>Welcome, {{ Auth::user()->name }}!</h1>

    <p><strong>Your coins:</strong> {{ Auth::user()->coins }}</p>

    <hr>

<h2 class="text-xl font-bold mt-6 mb-2">🎉 Your Created Events</h2>

@if ($createdEvents->count() > 0)
    <ul class="list-disc ml-5">
        @foreach ($createdEvents as $event)
            <li>
                <strong>{{ $event->title }}</strong><br>
                Deadline: {{ $event->deadline }}
            </li>
        @endforeach
    </ul>
@else
    <p>No events yet. Your created events will appear here.</p>
@endif

    <hr>

    <h2>Your Bets</h2>

    @if(Auth::user()->bets && Auth::user()->bets->count())
        <ul>
            @foreach(Auth::user()->bets as $bet)
                <li>
                    Bet on event: <strong>{{ $bet->event->title }}</strong><br>
                    Option: {{ $bet->option }}<br>
                    Amount: {{ $bet->amount }} coins
                </li>
            @endforeach
        </ul>
    @else
        <p>You haven't placed any bets yet. Your bets will appear here.</p>
    @endif
@endsection
