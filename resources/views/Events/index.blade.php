<x-layout title="Events">
    <h1 class="mb-4">Upcoming events</h1>
    <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('events.create') }}" class="btn btn-primary">
        + Create Event
    </a>
    </div>

    <div class="row">
        @forelse ($events as $event)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="badge text-bg-warning mb-2">{{ $event->club->name }}</span>
                        <h5 class="card-title">
                            <a href="{{ route('events.show', $event->id) }}">
                                {{ $event->title }}
                            </a>
                        </h5>
                        <p class="card-text mb-1"><strong>When:</strong> {{ $event->starts_at->format('D j M Y, g:i A') }}</p>
                        <p class="card-text mb-1"><strong>Where:</strong> {{ $event->venue }}</p>
                        <p class="card-text"><strong>Places:</strong> {{ $event->capacity ?? 'Unlimited' }}</p>
                        <p>
                            <strong>Registered:</strong>
                            @if($event->capacity)
                                {{ $event->attendees_count }} / {{ $event->capacity }}
                            @else
                                {{ $event->attendees_count }} / (No limit)
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col">
                <div class="alert alert-info">There are no upcoming events yet. Check back soon!</div>
            </div>
        @endforelse
    </div>

    {{ $events->links() }}
</x-layout>