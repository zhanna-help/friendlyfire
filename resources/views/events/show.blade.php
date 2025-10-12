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

    {{-- Форма: Сделать ставку (только если пользователь залогинен и статус open) --}}
    @auth
        @if ($event->status === 'open')
            <h3>Place a Bet:</h3>
            <form action="{{ route('bets.store') }}" method="POST">
                @csrf
                <input type="hidden" name="event_id" value="{{ $event->id }}">

                <label>
                    Choose option:
                    <select name="option" required>
                        <option value="A">{{ $event->option_a }}</option>
                        <option value="B">{{ $event->option_b }}</option>
                        @if ($event->option_c)
                            <option value="C">{{ $event->option_c }}</option>
                        @endif
                    </select>
                </label>

                <label>
                    Amount:
                    <input type="number" name="amount" min="1" required>
                </label>

                <button type="submit">Place Bet</button>
            </form>
        @endif
    @endauth

    {{-- Форма: Подтвердить победителя (только для создателя события и если статус open) --}}
    @auth
        @if (auth()->id() === $event->creator_id && $event->status === 'open')
            <h3>Confirm Winner:</h3>
            <form action="{{ route('events.resolve', $event->id) }}" method="POST">
                @csrf
                @method('PATCH')

                <label>
                    Select winner:
                    <select name="winner" required>
                        <option value="A">{{ $event->option_a }}</option>
                        <option value="B">{{ $event->option_b }}</option>
                        @if ($event->option_c)
                            <option value="C">{{ $event->option_c }}</option>
                        @endif
                    </select>
                </label>

                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded mt-2">
                    Close and Distribute Winnings
                </button>
            </form>
        @endif
    @endauth

    {{-- Отображение победителя, если событие завершено --}}
    @if ($event->status === 'resolved')
        <div class="mt-4 p-4 bg-green-100">
            <strong>Winner:</strong> Option {{ $event->winner }} —
            {{ $event->{'option_' . strtolower($event->winner)} }}
        </div>
    @endif
    
@endsection