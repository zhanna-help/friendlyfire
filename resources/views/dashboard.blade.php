@extends('layouts.app')

@section('content')
    <h1>Welcome, {{ Auth::user()->name }}!</h1>

    <p><strong>Your coins:</strong> {{ Auth::user()->coins }}</p>

    <hr>

    <h2>🎉 Your Created Events</h2>

    @if(Auth::user()->events && Auth::user()->events->count())
        <ul>
            @foreach(Auth::user()->events as $event)
                <li>
                    <strong>{{ $event->title }}</strong><br>
                    <small>{{ $event->description }}</small><br>
                    <small>Deadline: {{ $event->deadline }}</small>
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
