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
            <p>
            <strong>Registered:</strong>
            @if($event->capacity)
                {{ $event->attendees_count }} / {{ $event->capacity }}
            @else
                {{ $event->attendees_count }} / (No limit)  
            @endif
        </p>
            <h2 class="h5 mt-4">Who is coming</h2>
            <ul>
                @forelse ($event->attendees as $attendee)
                    <li>{{ $attendee->name }}</li>
                @empty
                    <li class="text-muted">No one has registered for this event yet.</li>
                @endforelse
            </ul>

            @if ($isRegistered)
    <form action="{{ route('registrations.destroy', $event) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Unregister</button>
    </form>

@elseif ($event->isFull())
    <button class="btn btn-secondary" disabled>Event Full</button>

@else
    <form action="{{ route('registrations.store', $event) }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-success">Register</button>
    </form>
@endif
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