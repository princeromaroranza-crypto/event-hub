<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Category;
use App\Models\Event;
use App\Models\Tag;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $events = Event::with(['category', 'organizer', 'tags'])
            ->withCount('registrations')
            ->upcoming()
            ->paginate(6);

        return view('events.index', compact('events'));
    }

    public function create()
    {
        $this->authorize('create', Event::class);

        $categories = Category::all();
        $tags = Tag::all();

        return view('events.create', compact('categories', 'tags'));
    }

    public function store(StoreEventRequest $request)
    {
        $this->authorize('create', Event::class);

        $data = $request->validated();
        $data['user_id'] = auth()->id();

        if ($request->hasFile('poster')) {
            $data['poster_path'] = $request->file('poster')->store('posters', 'public');
        }

        $event = Event::create($data);

        if ($request->filled('tags')) {
            $event->tags()->sync($request->tags);
        }

        return redirect()->route('events.index')
            ->with('success', 'Event created successfully!');
    }

    public function show(Event $event)
    {
        $event->load(['category', 'organizer', 'tags', 'attendees']);

        $isRegistered = auth()->check()
            ? $event->registrations()->where('user_id', auth()->id())->exists()
            : false;

        // Third-Party API Call: OpenWeatherMap
        $weather = null;
        $weatherError = null;

        try {
            $response = Http::timeout(8)->get('https://api.openweathermap.org/data/2.5/weather', [
                'q' => $event->location,
                'appid' => config('services.openweather.key'),
                'units' => 'metric',
            ]);

            if ($response->successful()) {
                $weather = $response->json();
            } else {
                $weatherError = 'Weather forecast is currently unavailable for this location.';
            }
        } catch (\Exception $e) {
            $weatherError = 'Weather service timed out or could not be reached.';
        }

        return view('events.show', compact('event', 'isRegistered', 'weather', 'weatherError'));
    }

    public function edit(Event $event)
    {
        $this->authorize('update', $event);

        $categories = Category::all();
        $tags = Tag::all();

        return view('events.edit', compact('event', 'categories', 'tags'));
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        $this->authorize('update', $event);

        $data = $request->validated();

        if ($request->hasFile('poster')) {
            if ($event->poster_path) {
                Storage::disk('public')->delete($event->poster_path);
            }
            $data['poster_path'] = $request->file('poster')->store('posters', 'public');
        }

        $event->update($data);
        $event->tags()->sync($request->input('tags', []));

        return redirect()->route('events.show', $event)
            ->with('success', 'Event updated successfully!');
    }

    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);

        if ($event->poster_path) {
            Storage::disk('public')->delete($event->poster_path);
        }

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully!');
    }
}