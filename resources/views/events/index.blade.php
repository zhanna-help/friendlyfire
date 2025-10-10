@extends('layouts.app')

@section('content')
    <h1>List of Events</h1>

    @if (session('success'))
        <div style="color: green; margin-top: 10px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="color: red; margin-top: 10px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (count($events) > 0)
        <ul>
            {{-- Search + Sort --}}
<form method="GET" action="{{ route('events.index') }}" class="mb-6 flex items-center gap-4">
    <input
        type="text"
        name="search"
        placeholder="Search events..."
        value="{{ request('search') }}"
        class="border rounded px-3 py-1"
    >

    <select name="sort" class="border rounded px-3 py-1">
        <option value="">Sort by</option>
        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
    </select>

    <button type="submit" class="bg-blue-500 text-white px-4 py-1 rounded">Apply</button>
</form>
            @foreach ($events as $event)
            
                <li style="margin-bottom: 30px;">
                    <strong>{{ $event->title }}</strong><br>
                    <small>{{ $event->description }}</small><br>
                    <small>Stream: <a href="{{ $event->stream_url }}" target="_blank">{{ $event->stream_url }}</a></small><br>
                    <small>Deadline: {{ $event->deadline }}</small><br>

                    <a href="{{ route('events.show', $event->id) }}">
                     <button>Go to Event Page</button>
                    </a>

                    <form action="{{ route('bets.store') }}" method="POST" style="margin-top: 10px;">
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
                            <input type="number" name="amount" min="1" required value="{{ old('amount') }}">
                        </label>

                        <button type="submit">Place bet</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @else
        <p>No events yet.</p>
        <p><strong>Location:</strong> {{ $event->location }}</p>
        <a href="{{ route('events.show', $event->id) }}">View</a>
    @endif
@endsection