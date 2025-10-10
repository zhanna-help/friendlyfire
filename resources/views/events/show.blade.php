@extends('layouts.app')

@section('content')
    <h1>{{ $event->title }}</h1>

    <p>{{ $event->description }}</p>
    <p><strong>Deadline:</strong> {{ $event->deadline }}</p>
    <p><strong>Stream:</strong> <a href="{{ $event->stream_url }}" target="_blank">{{ $event->stream_url }}</a></p>
    <p><strong>Location:</strong> {{ $event->location }}</p>

    <hr>

    <h2>Total Volume: {{ $volume }} coins</h2>

    <h3>All Bets:</h3>
    @if ($bets->count())
        <ul>
            @foreach ($bets as $bet)
                <li>
                    {{ $bet->user->name }} — Option: {{ $bet->option }}, Amount: {{ $bet->amount }}
                </li>
            @endforeach
        </ul>
    @else
        <p>No bets yet.</p>
    @endif

    <hr>

    @auth
        <h3>Place a Bet:</h3>
        <form action="{{ route('bets.store') }}" method="POST">
            @csrf
            <input type="hidden" name="event_id" value="{{ $event->id }}">

            <label>
                Choose option:
                <select name="option" required>
                    <option value="A">{{ $event->option_a }}</option>
                    <option value="B">{{ $event->option_b }}</option>
                    <option value="C">{{ $event->option_c }}</option>
                </select>
            </label>

            <label>
                Amount:
                <input type="number" name="amount" min="1" required>
            </label>

            <button type="submit">Place Bet</button>
        </form>
    @else
        <p><a href="{{ route('login') }}">Login</a> to place a bet.</p>
    @endauth
@endsection