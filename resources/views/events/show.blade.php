@extends('layouts.main')

@section('title', $event->title . ' - EventHub')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-start">
        <div>
            <span class="bg-indigo-100 text-indigo-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                {{ $event->category->name }}
            </span>
            <h1 class="text-3xl font-bold mt-2">{{ $event->title }}</h1>
            <p class="text-sm text-gray-500 mt-1">
                Organized by {{ $event->organizer->name }} &bull; {{ $event->event_date->format('F d, Y \a\t h:i A') }}
            </p>
        </div>

        <div class="flex space-x-2">
            @can('update', $event)
                <a href="{{ route('events.edit', $event) }}" class="bg-amber-500 text-white px-3 py-1.5 rounded text-sm hover:bg-amber-600">Edit</a>
            @endcan

            @can('delete', $event)
                <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Delete this event?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-3 py-1.5 rounded text-sm hover:bg-red-700">Delete</button>
                </form>
            @endcan
        </div>
    </div>

    @if($event->poster_path)
        <img src="{{ asset('storage/' . $event->poster_path) }}" alt="{{ $event->title }}" class="w-full max-h-80 object-cover rounded mt-4">
    @endif

    <div class="grid md:grid-cols-3 gap-6 mt-6">
        <div class="md:col-span-2 space-y-4">
            <h2 class="text-lg font-semibold">About This Event</h2>
            <p class="text-gray-700 whitespace-pre-line">{{ $event->description }}</p>

            <div>
                <h3 class="text-sm font-semibold text-gray-600 mb-1">Tags:</h3>
                @forelse($event->tags as $tag)
                    <span class="bg-gray-200 text-gray-800 text-xs px-2.5 py-1 rounded mr-1">#{{ $tag->name }}</span>
                @empty
                    <span class="text-xs text-gray-400">No tags</span>
                @endforelse
            </div>
        </div>

        <div class="space-y-4">
            {{-- Third-Party API: OpenWeatherMap Forecast Box --}}
            <div class="bg-sky-50 border border-sky-200 rounded-lg p-4">
                <h3 class="font-bold text-sky-900 text-sm uppercase">Live Weather at {{ $event->location }}</h3>
                @if($weather)
                    <div class="mt-2 flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-bold text-sky-800">{{ round($weather['main']['temp']) }}&deg;C</p>
                            <p class="text-sm capitalize text-sky-700">{{ $weather['weather'][0]['description'] ?? '' }}</p>
                            <p class="text-xs text-sky-600 mt-1">Humidity: {{ $weather['main']['humidity'] }}% | Wind: {{ $weather['wind']['speed'] }} m/s</p>
                        </div>
                        @if(isset($weather['weather'][0]['icon']))
                            <img src="https://openweathermap.org/img/wn/{{ $weather['weather'][0]['icon'] }}@2x.png" alt="Weather icon" class="w-16 h-16">
                        @endif
                    </div>
                @else
                    <p class="text-xs text-red-600 mt-2">{{ $weatherError }}</p>
                @endif
            </div>

            {{-- Registration Box --}}
            <div class="bg-gray-50 border rounded-lg p-4">
                <p class="text-sm"><strong>Venue:</strong> {{ $event->location }}</p>
                <p class="text-sm mt-1"><strong>Attendees:</strong> {{ $event->attendees->count() }} / {{ $event->capacity }}</p>

                <div class="mt-4">
                    @auth
                        @if($isRegistered)
                            <p class="text-green-700 font-semibold text-sm mb-2">You are registered for this event.</p>
                            <form method="POST" action="{{ route('events.cancel', $event) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-500 text-white py-2 rounded text-sm hover:bg-red-600">
                                    Cancel Registration
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('events.register', $event) }}" class="space-y-2">
                                @csrf
                                <input type="text" name="notes" placeholder="Optional note (e.g., Year & Section)"
                                       class="w-full border rounded px-3 py-1.5 text-sm">
                                <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded font-semibold text-sm hover:bg-indigo-700">
                                    Register Now
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="block text-center bg-indigo-600 text-white py-2 rounded text-sm font-semibold">
                            Log in to Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection