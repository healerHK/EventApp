@extends('layouts.master')

@section('title', $event->title)

@section('content')
<div class="event-detail-container">
    
    {{-- Flash Messages --}}

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Event Detail Card --}}

    <div class="event-detail-card">
        {{-- Event Details Left --}}
        <div class="event-detail-info">
            <h1 class="event-detail-title">{{ $event->title }}</h1>
            <p class="event-info"><strong>Date:</strong> {{ $event->event_date->format('d M Y H:i') }}</p>
            <p class="event-info"><strong>Location:</strong> {{ $event->location }}</p>
            <p class="event-info"><strong>Description:</strong> {{ $event->description }}</p>
            <p class="event-info"><strong>Capacity:</strong> {{ $event->capacity }}</p>
            <p class="event-info"><strong>Remaining Spots:</strong> {{ $remainingSeats }}</p>
            
            <p class="event-info">
                <strong>Categories:</strong>
                @foreach($event->categories as $category)
                    <span class="category-badge">{{ $category->name }}</span>
                @endforeach
            </p>

            {{--Booking Section --}}

            @if($remainingSeats > 0)
                @auth
                    @if($canEdit)
                        {{-- Organiser actions --}}
                        <div class="mt-3">
                            <a href="{{ route('events.edit', $event->id) }}" class="btn btn-secondary">Edit</a>
                            <form action="{{ route('events.destroy', $event->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </div>
                    @elseif($canBook)
                        
                        {{-- Attendee booking --}}

                        <form action="{{ route('bookings.store', $event->id) }}" method="POST" class="booking-form">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Tickets</label>
                                <input type="number" name="tickets" min="1" max="{{ $remainingSeats }}" class="form-control" required>
                            </div>
                            <button class="btn btn-primary">Book Now</button>
                        </form>
                    @else

                        {{-- Not eligible --}}
                        
                        <p class="text-danger">Only attendees can book this event. Please register as an attendee.</p>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Login For Book Now</a>
                @endauth
            @else
                <p class="text-danger">This event is fully booked.</p>
            @endif
        </div>

        {{-- Event Image Right --}}
        <div class="event-detail-image">
            @if($event->image)
                <img src="{{ asset('storage/' . $event->image) }}" 
                     alt="{{ $event->title }}" 
                     class="event-detail-img">
            @else
                <img src="{{ asset('storage/events/default.jpg') }}" 
                     alt="Default Event" 
                     class="event-detail-img">
            @endif
        </div>
    </div>
</div>
@endsection
