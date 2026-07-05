@extends('layouts.master')

@section('title', 'My Bookings')

@section('content')

{{-- User Bookings Dashboard --}}

<div class="dashboard-container">
    <h2>My Bookings</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Bookings Table --}}
    
    @if($bookings->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Tickets</th>
                    <th>Status</th>
                    <th>Booking Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td>
                            <a href="{{ route('events.show', $booking->event->id) }}">
                                {{ $booking->event->title }}
                            </a>
                        </td>
                        <td>{{ $booking->tickets }}</td>
                        <td>{{ ucfirst($booking->status) }}</td>
                        <td>{{ $booking->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to cancel this booking?')">Cancel</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>You have no bookings yet.</p>
    @endif
</div>
@endsection
