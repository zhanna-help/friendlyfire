<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'FriendlyFire')</title>
</head>
<body>

    <header>
        <h1>🔥 FriendlyFire</h1>

        <nav>
            <a href="/events">All Events</a>
            
            @auth
                <a href="/events/create">Create Event</a>
                <span>Coins: {{ auth()->user()->coins }}</span>
                
                <form action="/logout" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit">Log Out</button>
                </form>
            @else
                <a href="/login">Log In</a>
                <a href="/register">Register</a>
            @endauth
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

</body>
</html>