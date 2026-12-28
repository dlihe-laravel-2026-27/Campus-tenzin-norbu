<x-layout title="Clubs">
    <h1 class="mb-4">Clubs</h1>
    <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('clubs.create') }}" class="btn btn-primary">
        + Create Club
    </a>
    </div>

    <div class="row">
        
            @forelse ($clubs as $club)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">

                <span class="badge text-bg-warning mb-2">
                    {{ $club->name }}
                </span>

                <h5 class="card-title">
                    <a href="{{ route('clubs.show', $club->id) }}">
                        {{ $club->name }}
                    </a>
                </h5>

                <p class="card-text">
                    <strong>Places:</strong>
                    {{ $club->capacity ?? 'Unlimited' }}
                </p>

            </div>
        </div>
    </div>
@empty
    <p>No clubs found.</p>
@endforelse

    {{ $clubs->links() }}
</x-layout>