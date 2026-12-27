<x-layout title="Events">
    <h1 class="mb-4">Upcoming events</h1>

    <div class="row">
        {{-- @forelse is a foreach with an @empty part for when the list has nothing in it. --}}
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
                        {{-- starts_at is a date object (see the cast in the Event model), so we can format it. --}}
                        <p class="card-text mb-1"><strong>When:</strong> {{ $event->starts_at->format('D j M Y, g:i A') }}</p>
                        <p class="card-text mb-1"><strong>Where:</strong> {{ $event->venue }}</p>
                        {{-- ?? shows "Unlimited" when capacity is null. --}}
                        <p class="card-text"><strong>Places:</strong> {{ $event->capacity ?? 'Unlimited' }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col">
                <div class="alert alert-info">There are no upcoming events yet. Check back soon!</div>
            </div>
        @endforelse
    </div>

    {{-- Prints the page links (1, 2, 3, Next). Bootstrap-styled thanks to AppServiceProvider. --}}
    {{ $events->links() }}
</x-layout>