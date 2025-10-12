@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto p-6">

        <h1 class="text-2xl font-bold mb-4">List of Events</h1>

        {{-- Success message --}}
        @if (session('success'))
            <div class="text-green-600 mb-4">{{ session('success') }}</div>
        @endif

        {{-- Search and sort --}}
        <form method="GET" action="{{ route('events.index') }}" class="flex gap-4 items-center mb-6">
            <input
                type="text"
                name="search"
                placeholder="Search events..."
                value="{{ request('search') }}"
                class="border rounded px-3 py-1 w-1/2"
            >

            <select name="sort" class="border rounded px-3 py-1">
                <option value="">Sort by</option>
                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
            </select>

            <button type="submit" class="bg-blue-500 text-white px-4 py-1 rounded">Apply</button>
        </form>

        {{-- Tabs: Active / Completed --}}
        <div class="flex space-x-4 border-b border-gray-300 mb-6">
            <a href="?status=active" class="@if(request('status') !== 'completed') border-b-4 border-blue-500 font-semibold text-blue-600 @else text-gray-500 @endif py-2 px-1">
                Active Events
            </a>
            <a href="?status=completed" class="@if(request('status') === 'completed') border-b-4 border-blue-500 font-semibold text-blue-600 @else text-gray-500 @endif py-2 px-1">
                Completed Events
            </a>
        </div>

        @php
            $filtered = $events->filter(function ($event) {
                return request('status') === 'completed'
                    ? $event->status === 'resolved'
                    : $event->status === 'open';
            });
        @endphp

        @if ($filtered->count())
            <ul class="space-y-6">
                @foreach ($filtered as $event)
                    <li class="border border-gray-300 rounded p-4 shadow-sm">
                        <h2 class="text-lg font-semibold">{{ $event->title }}</h2>
                        <p class="text-sm text-gray-600 mb-1">{{ $event->description }}</p>
                        <p class="text-sm"><strong>Deadline:</strong> {{ $event->deadline }}</p>
                        <p class="text-sm"><strong>Location:</strong> {{ $event->location }}</p>
                        <p class="text-sm"><strong>Stream:</strong> <a href="{{ $event->stream_url }}" target="_blank" class="text-blue-600 underline">{{ $event->stream_url }}</a></p>

                        <a href="{{ route('events.show', $event->id) }}" class="inline-block mt-2 underline text-blue-600">Go to Event Page</a>

                        @auth
                            @if ($event->status === 'open')
                                <form action="{{ route('bets.store') }}" method="POST" class="mt-3 space-x-2">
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

                                    <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded">Place Bet</button>
                                </form>
                            @endif
                        @endauth
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-500">No events found.</p>
        @endif
    </div>
@endsection