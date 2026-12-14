@extends('layouts.main')

@section('title', 'Upcoming Events - EventHub')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Upcoming School Events</h1>

    @can('create', App\Models\Event::class)
        <a href="{{ route('events.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
            + Create New Event
        </a>
    @endcan
</div>

@if($events->isEmpty())
    <p class="bg-white p-6 rounded shadow text-gray-500">No upcoming events found.</p>
@else
    <div class="grid md:grid-cols-3 gap-6">
        @foreach($events as $event)
            <div class="bg-white rounded-lg shadow overflow-hidden flex flex-col">
                @if($event->poster_path)
                    <img src="{{ asset('storage/' . $event->poster_path) }}" alt="{{ $event->title }}" class="h-44 w-full object-cover">
                @else
                    <div class="h-44 bg-indigo-100 flex items-center justify-center text-indigo-500 font-semibold">
                        {{ $event->category->name }}
                    </div>
                @endif

                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600">
                            {{ $event->category->name }}
                        </span>
                        <h2 class="text-lg font-bold mt-1">{{ $event->title }}</h2>
                        <p class="text-sm text-gray-600 mt-2 line-clamp-2">{{ $event->description }}</p>

                        <div class="mt-3 flex flex-wrap gap-1">
                            @foreach($event->tags as $tag)
                                <span class="bg-gray-200 text-gray-700 text-xs px-2 py-0.5 rounded">#{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t text-xs text-gray-500 space-y-1">
                        <p><strong>Date:</strong> {{ $event->event_date->format('M d, Y h:i A') }}</p>
                        <p><strong>Location:</strong> {{ $event->location }}</p>
                        <p><strong>Slots:</strong> {{ $event->registrations_count }} / {{ $event->capacity }}</p>
                        <a href="{{ route('events.show', $event) }}" class="mt-3 block text-center bg-indigo-600 text-white py-2 rounded font-semibold hover:bg-indigo-700">
                            View Details & Weather
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $events->links() }}
    </div>
@endif
@endsection