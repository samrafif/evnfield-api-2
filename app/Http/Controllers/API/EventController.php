<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with(['venue', 'organizer'])
            ->active();

        if ($request->has('upcoming')) {
            $query->upcoming();
        }

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $events = $query->orderBy('start_time', 'asc')
            ->paginate(15);

        return response()->json($events);
    }

    public function store(Request $request)
    {
        if (!$request->user()->isOrganizer()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
            'image_url' => 'nullable|url',
            'venue.name' => 'required|string|max:255',
            'venue.address' => 'required|string',
            'venue.city' => 'required|string|max:255',
            'venue.state' => 'nullable|string|max:255',
            'venue.country' => 'required|string|max:255',
            'venue.postal_code' => 'nullable|string|max:20',
        ]);

        $event = DB::transaction(function () use ($validated, $request) {
            $venue = Venue::create($validated['venue']);

            return Event::create([
                'organizer_id' => $request->user()->id,
                'venue_id' => $venue->id,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'capacity' => $validated['capacity'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'image_url' => $validated['image_url'] ?? null,
            ]);
        });

        return response()->json($event->load(['venue', 'organizer']), 201);
    }

    public function show(Event $event)
    {
        return response()->json($event->load(['venue', 'organizer']));
    }

    public function update(Request $request, Event $event)
    {
        if ($event->organizer_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'sometimes|integer|min:1',
            'start_time' => 'sometimes|date',
            'end_time' => 'sometimes|date|after:start_time',
            'image_url' => 'nullable|url',
            'status' => 'sometimes|in:active,cancelled,completed',
        ]);

        $event->update($validated);

        return response()->json($event->load(['venue', 'organizer']));
    }

    public function destroy(Request $request, Event $event)
    {
        if ($event->organizer_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $event->update(['status' => 'cancelled']);
        $event->delete();

        return response()->json(['message' => 'Event deleted successfully']);
    }
}
