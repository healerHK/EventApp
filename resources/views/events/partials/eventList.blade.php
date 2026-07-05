@if($events->count())

    {{-- Event Cards List --}}

    <div class="event-container">
        @foreach($events as $event)
            <a href="{{ route('events.show', $event->id) }}" class="event-card-link">
                <div class="event-card">

                    {{-- Event Image On Left Side--}}

                    @if($event->image)
                        <div class="event-image">
                            <img src="{{ asset('storage/' . $event->image) }}" 
                                 alt="{{ $event->title }}" 
                                 class="event-img">
                        </div>
                    @endif

                    {{-- Event details On Middle --}}

                    <div class="event-details">
                        <h2 class="event-title">
                            {{ $event->title }}
                        </h2>

                        <p class="event-info"><strong>Date:</strong> {{ $event->event_date->format('d M Y H:i') }}</p>
                        <p class="event-info"><strong>Location:</strong> {{ $event->location }}</p>
                        <p class="event-info"><strong>Organiser:</strong> {{ $event->organiser->name }}</p>

                        <div class="event-categories">
                            <strong>Categories:</strong>
                            @foreach($event->categories as $category)
                                <span class="category-badge">{{ $category->name }}</span>
                            @endforeach
                        </div>
                    </div>

                    {{-- Remaining Seats On Right Side --}}

                    <div class="event-seats">
                        <p>
                            <span class="material-symbols-outlined">chair</span>
                            <strong></strong> {{ $event->capacity - $event->bookings->sum('tickets') }}
                        </p>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    {{-- Pagination With Bootstrap 5 --}}
    
    <div class="pagination-container">
        {{ $events->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
@else
    <p class="no-events">No events found for this category.</p>
@endif
