@extends('layouts.main')

@section('title', 'Create Event - EventHub')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">Create New Event</h1>

    <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-semibold mb-1">Event Title</label>
            <input type="text" name="title" value="{{ old('title') }}" class="w-full border rounded px-3 py-2">
            @error('title') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Category</label>
            <select name="category_id" class="w-full border rounded px-3 py-2">
                <option value="">-- Select Category --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Description</label>
            <textarea name="description" rows="4" class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
            @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Location (City,CountryCode)</label>
                <input type="text" name="location" value="{{ old('location', 'Biñan,PH') }}" class="w-full border rounded px-3 py-2">
                @error('location') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Capacity</label>
                <input type="number" name="capacity" value="{{ old('capacity', 50) }}" class="w-full border rounded px-3 py-2">
                @error('capacity') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Event Date & Time</label>
            <input type="datetime-local" name="event_date" value="{{ old('event_date') }}" class="w-full border rounded px-3 py-2">
            @error('event_date') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Tags</label>
            <div class="flex flex-wrap gap-3">
                @foreach($tags as $tag)
                    <label class="inline-flex items-center space-x-1 text-sm">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, old('tags', [])))>
                        <span>{{ $tag->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Event Poster (Optional, max 2MB)</label>
            <input type="file" name="poster" class="w-full text-sm">
            @error('poster') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end space-x-2 pt-4">
            <a href="{{ route('events.index') }}" class="px-4 py-2 border rounded">Cancel</a>
            <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded font-semibold hover:bg-indigo-700">Save Event</button>
        </div>
    </form>
</div>
@endsection