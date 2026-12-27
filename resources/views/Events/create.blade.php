<x-layout title="New event">
    <h1 class="mb-4">New event</h1>

    <div class="row">
        <div class="col-md-8 col-lg-6">
            <form action="{{ route('events.store') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="club_id" class="form-label">Club</label>
                    <select name="club_id" id="club_id" class="form-select @error('club_id') is-invalid @enderror">
                        <option value="">Choose a club</option>
                        @foreach ($clubs as $club)
                            {{-- @selected keeps the chosen club after a mistake. --}}
                            <option value="{{ $club->id }}" @selected(old('club_id') == $club->id)>{{ $club->name }}</option>
                        @endforeach
                    </select>
                    @error('club_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <x-input name="title" label="Title" required />
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" rows="4"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <x-input name="venue" label="Venue" required />
                <x-input name="starts_at" label="Starts at" type="datetime-local" required />
                <x-input name="capacity" label="Capacity (leave empty for unlimited)" type="number" />

                <button class="btn btn-primary">Save</button>
                <a href="{{ route('events.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
</x-layout>