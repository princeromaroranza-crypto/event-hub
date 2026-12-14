<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function myRegistrations()
    {
        $registrations = Registration::with(['event.category'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('registrations.index', compact('registrations'));
    }

    public function store(Request $request, Event $event)
    {
        $request->validate([
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        if ($event->registrations()->count() >= $event->capacity) {
            return back()->with('error', 'Sorry, this event has reached maximum capacity.');
        }

        $exists = Registration::where('user_id', auth()->id())
            ->where('event_id', $event->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'You are already registered for this event.');
        }

        Registration::create([
            'user_id' => auth()->id(),
            'event_id' => $event->id,
            'status' => 'confirmed',
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Successfully registered for ' . $event->title . '!');
    }

    public function destroy(Event $event)
    {
        Registration::where('user_id', auth()->id())
            ->where('event_id', $event->id)
            ->delete();

        return back()->with('success', 'Your registration has been cancelled.');
    }
}