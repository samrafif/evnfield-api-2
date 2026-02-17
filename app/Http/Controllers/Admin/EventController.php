<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Venue;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with(['venue', 'organizer'])
            ->orderBy('start_time', 'desc')
            ->paginate(20);

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        $organizers = User::whereIn('role', ['admin', 'organizer'])->get();
        return view('admin.events.create', compact('organizers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organizer_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'image_url' => 'nullable|url',
            'venue_name' => 'required|string|max:255',
            'venue_address' => 'required|string',
            'venue_city' => 'required|string|max:255',
            'venue_state' => 'nullable|string|max:255',
            'venue_country' => 'required|string|max:255',
            'venue_postal_code' => 'nullable|string|max:20',
        ]);

        DB::transaction(function () use ($validated) {
            $venue = Venue::create([
                'name' => $validated['venue_name'],
                'address' => $validated['venue_address'],
                'city' => $validated['venue_city'],
                'state' => $validated['venue_state'],
                'country' => $validated['venue_country'],
                'postal_code' => $validated['venue_postal_code'],
            ]);

            Event::create([
                'organizer_id' => $validated['organizer_id'],
                'venue_id' => $venue->id,
                'title' => $validated['title'],
                'description' => $validated['description'],
                'capacity' => $validated['capacity'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'image_url' => $validated['image_url'],
            ]);
        });

        return redirect()->route('admin.events.index')
            ->with('success', 'Event created successfully');
    }

    public function edit(Event $event)
    {
        $organizers = User::whereIn('role', ['admin', 'organizer'])->get();
        return view('admin.events.edit', compact('event', 'organizers'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'organizer_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'status' => 'required|in:active,cancelled,completed',
            'image_url' => 'nullable|url',
        ]);

        $event->update($validated);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event updated successfully');
    }

    public function destroy(Event $event)
    {
        $event->update(['status' => 'cancelled']);
        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Event deleted successfully');
    }

    public function attendees(Event $event)
    {
        $attendees = $event->registrations()->with('user')->get();
        return view('admin.events.attendees', compact('event', 'attendees'));
    }
}
