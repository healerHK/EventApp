@extends('layouts.master')
@section('content')
<div class="container mx-auto px-4 py-6 w-full">
    <h1 class="text-3xl font-bold mb-6 color ">Upcoming Events</h1>

     {{-- Category Filter Section --}}

    <div class="mb-4 flex items-center gap-2">
        <label for="category-filter" class="font-semibold" >Filter by Category:</label>
        <select id="category-filter" class="form-select w-auto">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        {{-- Loading indicator for AJAX requests (initially hidden) --}}

        <span id="loading" style="display:none;" class="ml-2 text-blue-500">Loading...</span>
    </div>

    {{-- Event List Section --}}

    <div id="event-list">
        @include('events.partials.eventList', ['events' => $events])
    </div>

    <script>

    // JavaScript for handling category filter and AJAX loading

    const filter = document.getElementById('category-filter');
    const loading = document.getElementById('loading');
    let categoryChanged = false;

    // Track if category filter has changed

    function loadEvents(url) {
        loading.style.display = 'inline';
        fetch(url)
            .then(res => res.text())
            .then(html => {
                document.getElementById('event-list').innerHTML = html;
                loading.style.display = 'none';
                attachPaginationLinks(); 
            });
    }

    // Event listener for category filter change

    filter.addEventListener('change', function() {
        category = true;
        loadEvents("{{ route('events.filter') }}?category=" + this.value);
    });

    // Attach click event listeners to pagination links

    function attachPaginationLinks() {
        document.querySelectorAll('#event-list .pagination a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                loadEvents(this.href + "&category=" + filter.value);
            });
        });
    }

    if (categoryChanged === true) {
        attachPaginationLinks();
    }
    </script>

</div>
@endsection
