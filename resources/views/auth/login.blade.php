<x-guest-layout>
    <div class="bg-white p-8 rounded shadow">
        <h2 class="text-2xl font-bold mb-6 text-center">Log in to FriendlyFire</h2>

        @if (session('status'))
            <div class="mb-4 text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" class="border w-full p-2 rounded mt-1" type="email" name="email" required autofocus />
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input id="password" class="border w-full p-2 rounded mt-1" type="password" name="password" required />
            </div>

            <div class="mb-4 flex items-center">
                <input id="remember_me" type="checkbox" name="remember" class="mr-2">
                <label for="remember_me" class="text-sm text-gray-700">Remember me</label>
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Log in
                </button>

                <a class="text-sm text-blue-600 hover:underline" href="{{ route('register') }}">
                    Register
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
