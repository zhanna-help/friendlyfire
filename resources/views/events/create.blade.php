@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-10">
    <h1 class="text-2xl font-bold mb-6">Create New Event</h1>

    <form method="POST" action="{{ route('events.store') }}">
        @csrf

        <!-- Title -->
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium">Title</label>
            <input type="text" name="title" id="title" class="w-full border border-gray-300 rounded p-2" required>
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium">Description</label>
            <textarea name="description" id="description" rows="4" class="w-full border border-gray-300 rounded p-2"></textarea>
        </div>

        <!-- Location -->
        <label for="location">Location:</label>
        <input type="text" name="location" id="location" required>

        <!-- Stream URL -->
        <div class="mb-4">
            <label for="stream_url" class="block text-sm font-medium">Stream URL</label>
            <input type="url" name="stream_url" id="stream_url" class="w-full border border-gray-300 rounded p-2">
        </div>

        <!-- Date -->
        <div class="mb-4">
            <label for="date" class="block text-sm font-medium">Event Date</label>
            <input type="date" name="date" id="date" class="w-full border border-gray-300 rounded p-2" required>
        </div>

        <!-- Option A -->
        <div class="mb-4">
            <label for="option_a" class="block text-sm font-medium">Option A</label>
            <input type="text" name="option_a" id="option_a" class="w-full border border-gray-300 rounded p-2" required>
        </div>

        <!-- Option B -->
        <div class="mb-4">
            <label for="option_b" class="block text-sm font-medium">Option B</label>
            <input type="text" name="option_b" id="option_b" class="w-full border border-gray-300 rounded p-2" required>
        </div>

        <!-- Option C -->
        <div class="mb-4">
            <label for="option_c" class="block text-sm font-medium">Option C</label>
            <input type="text" name="option_c" id="option_c" class="w-full border border-gray-300 rounded p-2">
        </div>

        <!-- Deadline -->
        <div class="mb-4">
            <label for="deadline" class="block text-sm font-medium">Voting Deadline</label>
            <input type="datetime-local" name="deadline" id="deadline" class="w-full border border-gray-300 rounded p-2" required>
        </div>

        <div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Create Event</button>
        </div>
    </form>
</div>
@endsection