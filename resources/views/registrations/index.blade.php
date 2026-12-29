<x-layout title="My Events">
    <h1 class="mb-4">My Events</h1>
    <div class="list-group">
        @forelse ($events as $event)
        <div class="list-group-item d-flex justify-content-between align-items-center">
            <div>
                <a href="{{ route('events.show', $event) }}" class="fw-bold">{{$event->title}}</a>
                <div class="text-muted small">
                    {{ $event->starts_at->format('D j M Y, g:i A') }} at {{ $event->venue }}
                </div>
            </div>
            <form action="{{ route('registrations.destroy', $event) }}" method="POST"
                onsubmit="return confirm('Are you sure you want to unregister from this event?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Unregister</button>  
                </form> 
            </div>
        @empty
            <div class="list-group-item text-muted">
                You are not registered for any events yet. <a href="{{ route('events.index') }}">Browse events</a> to register.
            </div>
        @endforelse
    </div>
</x-layout>