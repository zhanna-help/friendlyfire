<x-guest-layout>
    <div class="bg-white p-8 rounded shadow">
        <h2 class="text-2xl font-bold mb-6 text-center">Register for FriendlyFire</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input id="name" name="name" type="text" class="border w-full p-2 rounded mt-1" required autofocus />
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" name="email" type="email" class="border w-full p-2 rounded mt-1" required />
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input id="password" name="password" type="password" class="border w-full p-2 rounded mt-1" required />
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="border w-full p-2 rounded mt-1" required />
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Register
                </button>

                <a class="text-sm text-blue-600 hover:underline" href="{{ route('login') }}">
                    Already have an account?
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
