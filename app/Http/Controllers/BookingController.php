<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Apply middleware to all methods
    public function __construct()
    {
        $this->middleware(['auth', 'role:attendee']);
    }

    // List all bookings of the logged-in attendee
    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())->with('event')->get();
        return view('bookings.index', compact('bookings'));
    }

    // Book an event
    public function store(Request $request, Event $event)
    {
        // Check if event is upcoming
        if ($event->event_date < now()) {
            return redirect()->route('events.show', $event->id)
                ->with('error', 'Cannot book past events.');
        }

        // Check if event is full
        $bookedSeats = Booking::where('event_id', $event->id)->sum('tickets');
        if ($bookedSeats >= $event->capacity) {
            return redirect()->route('events.show', $event->id)
                ->with('error', 'Event is fully booked.');
        }

        // Check if user already booked this event
        $alreadyBooked = Booking::where('event_id', $event->id)
            ->where('user_id', Auth::id())
            ->exists();
        if ($alreadyBooked) {
            return redirect()->route('events.show', $event->id)
                ->with('error', 'You have already booked this event.');
        }

        // Validate tickets
        $validated = $request->validate([
            'tickets' => 'required|integer|min:1|max:' . ($event->capacity - $bookedSeats),
        ]);

        Booking::create([
            'event_id' => $event->id,
            'user_id' => Auth::id(),
            'tickets' => $validated['tickets'],
            'status' => 'confirmed',
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking successful!');
    }

    // Cancel a booking
    public function destroy(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking cancelled.');
    }
}
