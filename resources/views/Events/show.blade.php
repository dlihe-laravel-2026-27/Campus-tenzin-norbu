<x-layout :title="$event->title">
    <a href="{{ route('events.index') }}" class="btn btn-link px-0 mb-3">&larr; All events</a>

    <div class="card">
        <div class="card-body">
            <span class="badge text-bg-warning mb-2">{{ $event->club->name }}</span>
            <h1 class="card-title">{{ $event->title }}</h1>
            <p class="mb-1"><strong>When:</strong> {{ $event->starts_at->format('l j F Y, g:i A') }}</p>
            <p class="mb-1"><strong>Where:</strong> {{ $event->venue }}</p>
            <p><strong>Places:</strong> {{ $event->capacity ?? 'Unlimited' }}</p>
            <p class="card-text">{{ $event->description }}</p>
        </div>
    </div>

     <div class="gap-3 mt-3 d-flex">
        <a href="{{ route('events.edit', $event->id) }}" class="btn btn-primary">Edit</a>

        <form action="{{ route('events.destroy', $event->id) }}" method="POST" 
            onsubmit="return confirm('Are you sure you want to delete this event?');">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline-danger">Delete</button>
        </form>
</div>
</x-layout>