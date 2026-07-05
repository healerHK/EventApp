@extends('layouts.master')

@section('title','Create Event')

@section('content')

{{-- Event Create Form --}}

<div class="event-form-container">
    <h1>{{ 'Create Event' }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label for="location">Location</label>
            <input type="text" name="location" id="location" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="event_date">Event Date</label>
            <input type="datetime-local" name="event_date" id="event_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="capacity">Capacity</label>
            <input type="number" name="capacity" id="capacity" min="1" max="1000" class="form-control" required>
        </div>

        {{-- Event Image Upload --}}
        <div class="mb-3">
            <label for="image">Event Image</label>
            <input type="file" name="image" id="image" class="form-control">
        </div>

        {{-- Event Categories Select --}}

        <div class="mb-3">
            <label for="categories">Categories</label>
            <select name="categories[]" multiple>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ in_array($category->id, old('categories', [])) ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
             <p class="text-sm text-gray-500 mt-1">
                Hold Ctrl (Windows) or Command (Mac) to select multiple categories.
            </p>
        </div>

        <button type="submit" class="btn btn-primary">Create Event</button>
        <a href="{{ url()->previous() }}" class="btn btn-cancel" onclick="return confirm('You have unsaved changes. Are you sure you want to cancel??');"> Cancel </a>
    </form>
</div>
@endsection
