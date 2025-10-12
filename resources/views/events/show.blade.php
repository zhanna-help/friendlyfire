@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto p-6">

        {{-- Название события --}}
        <h1 class="text-2xl font-bold mb-2">{{ $event->title }}</h1>

        <p class="text-gray-700 mb-1"><strong>Deadline:</strong> {{ $event->deadline }}</p>
        <p class="text-gray-700 mb-1"><strong>Stream:</strong>
            @if($event->stream_url)
                <a href="{{ $event->stream_url }}" target="_blank" class="text-blue-600 underline">{{ $event->stream_url }}</a>
            @else
                <span class="text-gray-500 italic">No stream link</span>
            @endif
        </p>
        <p class="text-gray-700 mb-1"><strong>Location:</strong> {{ $event->location }}</p>

        <hr class="my-4">

        {{-- Общая сумма ставок --}}
        <p class="mb-4"><strong>Total Volume:</strong> {{ $volume }} coins</p>

        {{-- Все ставки --}}
        <h2 class="text-lg font-semibold mb-2">All Bets:</h2>
        @if ($bets->count())
            <ul class="mb-6 space-y-1">
                @foreach ($bets as $bet)
                    <li class="text-sm text-gray-800">
                        {{ $bet->user->name }} — Option: {{ $bet->option }}, Amount: {{ $bet->amount }}
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-500 mb-6 italic">No bets yet.</p>
        @endif

        {{-- Форма для ставки --}}
        @auth
            @if ($event->status === 'open')
                <h3 class="text-lg font-semibold mb-2">Place a Bet:</h3>
                <form action="{{ route('bets.store') }}" method="POST" class="mb-6 flex gap-4 items-center">
                    @csrf
                    <input type="hidden" name="event_id" value="{{ $event->id }}">

                    <select name="option" required class="border rounded px-2 py-1">
                        <option value="A">{{ $event->option_a }}</option>
                        <option value="B">{{ $event->option_b }}</option>
                        @if($event->option_c)
                            <option value="C">{{ $event->option_c }}</option>
                        @endif
                    </select>

                    <input type="number" name="amount" min="1" required class="border rounded px-2 py-1 w-20" placeholder="Coins">

                    <button type="submit" class="bg-green-500 text-white px-4 py-1 rounded">Place Bet</button>
                </form>
            @endif
        @endauth

        {{-- Форма для выбора победителя (если создатель) --}}
        @auth
            @if (auth()->id() === $event->creator_id && $event->status === 'open')
                <h3 class="text-lg font-semibold mb-2">Close and Distribute Winnings</h3>
                <form action="{{ route('events.resolve', $event->id) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PATCH')

                    <label class="block">
                        <span class="text-sm">Select winner:</span>
                        <select name="winner" required class="border rounded px-2 py-1 mt-1">
                            <option value="A">{{ $event->option_a }}</option>
                            <option value="B">{{ $event->option_b }}</option>
                            @if($event->option_c)
                                <option value="C">{{ $event->option_c }}</option>
                            @endif
                        </select>
                    </label>

                    <button type="submit" class="bg-blue-600 text-white px-4 py-1 rounded">Confirm Winner</button>
                </form>
            @endif
        @endauth

        {{-- Победитель (если закрыто) --}}
        @if ($event->status === 'resolved')
            <div class="mt-6 p-4 bg-green-100 rounded">
                <strong>Winner:</strong> Option {{ $event->winner }} —
                {{ $event->{'option_' . strtolower($event->winner)} }}
            </div>
        @endif
    </div>
@endsection