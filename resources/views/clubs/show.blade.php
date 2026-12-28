
<x-layout :title="$club->name">
    <a href="{{ route('clubs.index') }}" class="btn btn-link px-0 mb-3">&larr; All clubs</a>

    <div class="card">
        <div class="card-body">
            <span class="badge text-bg-warning mb-2">{{ $club->name }}</span>

            <h1 class="card-title">{{ $club->name }}</h1>

            <p><strong>Places:</strong> {{ $club->capacity ?? 'Unlimited' }}</p>

            <p class="card-text">{{ $club->description }}</p>
        </div>
    </div>

    <div class="gap-3 mt-3 d-flex">
        <a href="{{ route('clubs.edit', $club->id) }}" class="btn btn-primary">Edit</a>

        <form action="{{ route('clubs.destroy', $club->id) }}" method="POST"
              onsubmit="return confirm('Are you sure you want to delete this club?');">
            @csrf
            @method('DELETE')

            <button class="btn btn-outline-danger">Delete</button>
        </form>
    </div>
</x-layout>
