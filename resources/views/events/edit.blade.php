@extends('layouts.master')

@section('title', 'Edit Event')

@section('content')

{{-- Event Edit Form --}}
<div class="event-form-container">

    <h1>Edit Event</h1>
    <form action="{{ route('events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title', $event->title) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ old('description', $event->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Location</label>
            <input type="text" name="location" value="{{ old('location', $event->location) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Date</label>
            <input type="datetime-local" name="event_date"
                value="{{ old('event_date', $event->event_date->format('Y-m-d\TH:i')) }}"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Capacity</label>
            <input type="number" name="capacity" value="{{ old('capacity', $event->capacity) }}" class="form-control">
        </div>

        {{-- Event Image Update--}}

        <div class="mb-3">
            @if($event->image)
                <p>Current Image:</p>
                <img src="{{ asset('storage/' . $event->image) }}" alt="Event Image" width="200" class="mb-2">
            @elseif($event->image === null)
                <label for="image">Event Image</label>
                <input type="file" name="image" id="image" class="form-control">
            @endif
            <input type="file" name="image" class="form-control">
        </div>
        
        {{-- Event Categories Update --}}
        
        <div class="mb-3">
            <label>Categories</label>
            <select name="categories[]" multiple class="form-control">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ in_array($category->id, old('categories', $event->categories->pluck('id')->toArray() ?? [])) ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <p class="text-sm text-gray-500 mt-1">
                Hold Ctrl (Windows) or Command (Mac) to select multiple categories.
            </p>
        </div>
        <button type="submit" class="btn btn-primary">Update Event</button>
        <a href="{{ url()->previous() }}" class="btn btn-cancel" onclick="return confirm('You have unsaved changes. Are you sure you want to cancel??');"> Cancel </a>
        
    </form>

</div>
@endsection
