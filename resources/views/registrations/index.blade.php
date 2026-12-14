@extends('layouts.main')

@section('title', 'My Registrations - EventHub')

@section('content')
<h1 class="text-2xl font-bold mb-6">My Registered Events</h1>

@if($registrations->isEmpty())
    <p class="bg-white p-6 rounded shadow text-gray-500">You have not registered for any events yet.</p>
@else
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b text-xs uppercase text-gray-600">
                <tr>
                    <th class="p-4">Event</th>
                    <th class="p-4">Category</th>
                    <th class="p-4">Schedule</th>
                    <th class="p-4">Notes</th>
                    <th class="p-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y text-sm">
                @foreach($registrations as $reg)
                    <tr>
                        <td class="p-4 font-semibold">
                            <a href="{{ route('events.show', $reg->event) }}" class="text-indigo-600 hover:underline">
                                {{ $reg->event->title }}
                            </a>
                        </td>
                        <td class="p-4">{{ $reg->event->category->name }}</td>
                        <td class="p-4">{{ $reg->event->event_date->format('M d, Y h:i A') }}</td>
                        <td class="p-4 text-gray-500">{{ $reg->notes ?? '—' }}</td>
                        <td class="p-4 text-right">
                            <form method="POST" action="{{ route('events.cancel', $reg->event) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Cancel</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $registrations->links() }}</div>
@endif
@endsection