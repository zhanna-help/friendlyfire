@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto p-6">

        <h1 class="text-2xl font-bold mb-4">Welcome, {{ auth()->user()->name }}</h1>
        <p class="mb-6">Your balance: <strong>{{ auth()->user()->coins }} coins</strong></p>

        {{-- Tabs --}}
        <div class="flex space-x-4 border-b border-gray-300 mb-6">
            <a href="?tab=created" class="@if(request('tab') === 'created' || !request('tab')) border-b-4 border-blue-500 font-semibold text-blue-600 @else text-gray-500 @endif py-2 px-1">
                Your Created Events
            </a>
            <a href="?tab=bets" class="@if(request('tab') === 'bets') border-b-4 border-blue-500 font-semibold text-blue-600 @else text-gray-500 @endif py-2 px-1">
                Your Bets
            </a>
            <a href="?tab=results" class="@if(request('tab') === 'results') border-b-4 border-blue-500 font-semibold text-blue-600 @else text-gray-500 @endif py-2 px-1">
                Your Results
            </a>
        </div>

        {{-- Created Events --}}
        @if(request('tab') === 'created' || !request('tab'))
            <h2 class="text-lg font-semibold mb-2">Your Created Events</h2>
            @php
                $events = \App\Models\Event::where('creator_id', auth()->id())->get();
            @endphp
            @if ($events->count())
                <ul class="list-disc ml-5 text-gray-800">
                    @foreach ($events as $event)
                        <li>{{ $event->title }} — {{ $event->status }}</li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">You haven't created any events yet.</p>
            @endif
        @endif

        {{-- Bets --}}
        @if(request('tab') === 'bets')
            <h2 class="text-lg font-semibold mb-2">Your Bets</h2>
            @php
                $bets = \App\Models\Bet::with('event')->where('user_id', auth()->id())->get();
            @endphp
            @if ($bets->count())
                <ul class="list-disc ml-5 text-gray-800">
                    @foreach ($bets as $bet)
                        <li>
                            On <strong>{{ $bet->event->title }}</strong> — Option {{ $bet->option }}, Amount: {{ $bet->amount }} coins
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">You haven't placed any bets yet.</p>
            @endif
        @endif

        {{-- Results --}}
        @if(request('tab') === 'results')
            <h2 class="text-lg font-semibold mb-2">Your Results</h2>
            @php
                $resolvedBets = \App\Models\Bet::with('event')
                    ->where('user_id', auth()->id())
                    ->whereHas('event', fn($q) => $q->where('status', 'resolved'))
                    ->get();
            @endphp
            @if ($resolvedBets->count())
                <ul class="list-disc ml-5 text-gray-800">
                    @foreach ($resolvedBets as $bet)
                        @php
                            $event = $bet->event;
                            $isWinner = $bet->option === $event->winner;
                        @endphp
                        <li>
                            {{ $event->title }} — 
                            <span class="{{ $isWinner ? 'text-green-600' : 'text-red-600' }}">
                                {{ $isWinner ? 'Won +' : 'Lost -' }} {{ $bet->amount }} coins
                            </span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">No results yet.</p>
            @endif
        @endif

    </div>
@endsection
