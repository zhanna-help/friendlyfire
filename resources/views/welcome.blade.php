@extends('layouts.app')

@section('content')
<div style="max-width: 800px; margin: 50px auto; text-align: center; padding: 30px;">
    <h1 style="font-size: 3rem; font-weight: bold;">🎯 FriendlyFire</h1>
    <p style="font-size: 1.2rem; margin-top: 20px;">
        Predict what happens next in your friend group! Create events, place bets, and see who's right.
    </p>

    <div style="margin-top: 40px;">
        <a href="{{ route('events.index') }}" style="margin: 10px; padding: 10px 20px; background-color: #3490dc; color: white; text-decoration: none; border-radius: 5px;">
            View All Events
        </a>

        @auth
            <a href="{{ route('events.create') }}" style="margin: 10px; padding: 10px 20px; background-color: #38c172; color: white; text-decoration: none; border-radius: 5px;">
                Create Event
            </a>
        @endauth

        @guest
            <a href="{{ route('login') }}" style="margin: 10px; padding: 10px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 5px;">
                Login / Register
            </a>
        @endguest
    </div>
</div>
@endsection
