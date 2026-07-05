@extends('layouts.master')

@section('content')

{{-- Organiser Dashboard --}}

<div class="dashboard-container">
    <h1>Organiser Dashboard</h1>
    <p>Welcome, {{ Auth::user()->name }}. Here are your events:</p>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(count($events) > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Event Title</th>
                    <th>Date</th>
                    <th>Capacity</th>
                    <th>Booked Seats</th>
                    <th>Remaining Spots</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $event)
                    <tr>
                        <td>{{ $event->title }}</td>
                        <td>{{ $event->event_date}}</td>
                        <td>{{ $event->capacity }}</td>
                        <td>{{ $event->booked_count }}</td>
                        <td>{{ $event->remaining_spots }}</td>
                        <td>
                            <a href="{{ route('events.edit', $event->id) }}" class="btn btn-sm btn-primary">Edit</a>

                            <form action="{{ route('events.destroy', $event->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
   
    @else
        <p>You have not created any events yet.</p>
    @endif

</div>
@endsection
