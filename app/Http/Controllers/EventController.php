<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\Event;
use App\Models\Category; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    // Apply organiser middleware except for publicIndex and show
    public function __construct()
    {
        $this->middleware(['auth', 'role:organiser'])->except(['publicIndex', 'show', 'filter']);
    }

    
    // Public home page 
     
    public function publicIndex()
    {
        $events = Event::where('event_date', '>', now())
            ->orderBy('event_date')
            ->with(['categories', 'organiser'])
            ->paginate(8);

        $categories = Category::all();

        return view('events.publicIndex', compact('events', 'categories'));
    }

    
    // Show all events created by the organiser
    
    public function index()
    {
        $events = Event::where('organiser_id', Auth::id())->get();
        return view('events.index', compact('events'));
    }

    
    // Show form to create a new event
     
    public function create()
    {
        $categories = Category::all();
        return view(('events.create'), compact('categories'));
    }

   
    // Store new event
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'event_date' => 'required|date|after:now',
            'capacity' => 'required|integer|min:1|max:10000',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $validated['organiser_id'] = Auth::id();

        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('events', 'public'); 
            $validated['image'] = $path;
        }

        $event = Event::create($validated);

        // Sync categories
        $event->categories()->sync($request->input('categories', []));

        return redirect()->route('organiser.dashboard')->with('success', 'Event created successfully.');
    }

    //Organiser Dashboard - shows all events with bookings summary

    public function dashboard()
    {
        $organiserId = Auth::id();

        $events = DB::table('events as e')
            ->leftJoin('bookings as b', 'e.id', '=', 'b.event_id')
            ->select(
                'e.id',
                'e.title',
                'e.event_date',
                'e.capacity',
                DB::raw('IFNULL(SUM(b.tickets), 0) as booked_count'),
                DB::raw('(e.capacity - IFNULL(SUM(b.tickets), 0)) as remaining_spots')
            )
            ->where('e.organiser_id', $organiserId)
            ->groupBy('e.id', 'e.title', 'e.event_date', 'e.capacity')
            ->orderBy('e.event_date', 'asc')
            ->get();

        return view('events.dashboard', compact('events'));
    }

    // Show event details (for public, attendee, or organiser)

    public function show(Event $event)
    {
        // Calculate remaining spots
        $bookedSeats = $event->bookings()->sum('tickets');
        $remainingSeats = $event->capacity - $bookedSeats;

        // Attendee book?
        $canBook = false;
        if (Auth::check() && Auth::user()->role === 'attendee') {
            $canBook = ($remainingSeats > 0) &&
                       ($event->event_date > now());
        }


        // Organiser edit/delete
        $canEdit = Auth::check() && Auth::user()->role === 'organiser' && $event->organiser_id === Auth::id();
        return view('events.show', compact('event', 'remainingSeats', 'canBook', 'canEdit'));
    }

     // Filter events by category
    
    public function filter(Request $request)
    {
        $categoryId = $request->input('category');
        $query = Event::where('event_date', '>', now())->with(['categories', 'organiser']);

        if ($categoryId) {
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        $events = $query->paginate(8)->withQueryString();

         if ($request->ajax()) {
            return $this->renderEventList($events);
        }

        return view('events.partials.eventList', compact('events'))->render();
    }


    // Edit event

    public function edit(Event $event)
    {
        $categories = Category::all(); 
        return view('events.edit', compact('event', 'categories'));
    }

    //  Update event
     

    public function update(Request $request, Event $event)
    {
        $this->authorizeAction($event);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'location'    => 'required|string|max:255',
            'event_date'  => 'required|date|after:now',
            'capacity'    => 'required|integer|min:1',
            'categories'  => 'array',
            'categories.*'=> 'exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle image upload 
        if ($request->hasFile('image')) {
            if ($event->image && \Storage::disk('public')->exists($event->image)) {
                \Storage::disk('public')->delete($event->image);
            }
            $path = $request->file('image')->store('events', 'public');
            $validated['image'] = $path;
        }

        $event->update($validated);

        // Categories
        $event->categories()->sync($request->input('categories', []));

        return redirect()
            ->route('events.show', $event->id)
            ->with('success', 'Event updated successfully.');
    }



    // Delete event
    
    public function destroy(Event $event)
    {
        $this->authorizeAction($event);

        if ($event->bookings()->count() > 0) {
            return redirect()->route('organiser.dashboard')
                ->with('error', 'Cannot delete an event that has bookings.');
        }

        $event->delete();
        return redirect()->route('organiser.dashboard')->with('success', 'Event deleted successfully.');
    }

    /**
     * Ensure organiser owns the event
     */
    private function authorizeAction(Event $event)
    {
        if ($event->organiser_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }

}