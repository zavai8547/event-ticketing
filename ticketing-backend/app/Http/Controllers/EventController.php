<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    // Create and save a new event
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullName' => 'required|string',
            'idNumber' => 'required|string',
            'eventTitle' => 'required|string',
            'eventDescription' => 'required|string',
            'ticketPrice' => 'required|numeric',
            'eventDate' => 'required|date',
            'location' => 'required|string',
            'poster' => 'nullable|image|max:2048',
        ]);

        $posterPath = null;

        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('posters', 'public');
        }

        $event = Event::create([
            'organizer'     => $validated['fullName'],
            'title'         => $validated['eventTitle'],
            'description'   => $validated['eventDescription'],
            'date'          => $validated['eventDate'],
            'location'      => $validated['location'],
            'price'         => $validated['ticketPrice'],
            'poster_url'    => $posterPath ? asset('storage/' . $posterPath) : null,
            'status'        => 'pending',
        ]);

        return response()->json([
            'message' => 'Event created successfully',
            'event' => $event
        ], 201);
    }

    // List all events
    public function index()
    {
        $events = Event::orderBy('created_at', 'desc')->get();

        return response()->json([
            'events' => $events
        ]);
    }

    // Approve event
    public function approve(Event $event)
    {
        $event->update(['status' => 'approved']);
        return response()->json([
            'message' => 'Event approved',
            'event' => $event
        ]);
    }

    // Reject event
    public function reject(Event $event)
    {
        $event->update(['status' => 'rejected']);
        return response()->json([
            'message' => 'Event rejected',
            'event' => $event
        ]);
    }

    // Delete event
    public function destroy(Event $event)
    {
        $event->delete();

        return response()->json([
            'message' => 'Event deleted successfully.'
        ]);
    }

    // Toggle sold-out status
    public function toggleSoldOut(Event $event)
    {
        $event->sold_out = !$event->sold_out;
        $event->save();

        return response()->json([
            'message' => $event->sold_out ? 'Event marked as sold out.' : 'Event marked as available.',
            'event' => $event
        ]);
    }
}
