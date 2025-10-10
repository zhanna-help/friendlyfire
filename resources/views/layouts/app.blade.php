<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FriendlyFire</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css">
</head>
<body class="bg-gray-100 text-gray-900">

    {{-- Navbar --}}
    <nav class="bg-white shadow-md p-4 flex justify-between items-center">
        <div>
            <a href="{{ url('/') }}" class="text-xl font-bold text-blue-600">FriendlyFire</a>
        </div>
        <div class="space-x-4">
            <a href="{{ route('events.index') }}" class="text-gray-700 hover:text-blue-500">Events</a>

            @auth
                <a href="{{ route('events.create') }}" class="text-gray-700 hover:text-blue-500">Create Event</a>
                <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-500">Dashboard</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-800">Logout</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-500">Login</a>
                <a href="{{ route('register') }}" class="text-gray-700 hover:text-blue-500">Register</a>
            @endguest
        </div>
    </nav>

    {{-- Content --}}
    <main class="p-6">
        @yield('content')
    </main>

</body>
</html>
