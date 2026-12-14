<nav class="bg-indigo-700 text-white shadow">
    <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
        <div class="flex items-center space-x-6">
            <a href="{{ route('events.index') }}" class="font-bold text-xl tracking-wide">EventHub</a>
            <a href="{{ route('events.index') }}" class="hover:underline text-sm">Upcoming Events</a>

            @auth
                <a href="{{ route('registrations.index') }}" class="hover:underline text-sm">My Registrations</a>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('events.create') }}" class="hover:underline text-sm font-semibold">+ Create Event</a>
                    <a href="{{ route('admin.categories.index') }}" class="hover:underline text-sm">Categories</a>
                @endif
            @endauth
        </div>

        <div class="flex items-center space-x-4 text-sm">
            @auth
                <span>{{ auth()->user()->name }} <span class="bg-indigo-900 px-2 py-0.5 rounded text-xs uppercase">{{ auth()->user()->role }}</span></span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hover:underline">Log in</a>
                <a href="{{ route('register') }}" class="bg-white text-indigo-700 px-3 py-1 rounded font-semibold">Register</a>
            @endauth
        </div>
    </div>
</nav>