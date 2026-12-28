
<x-layout title="New club">
    <h1 class="mb-4">Create a new club</h1>

    <div class="row">
        <div class="col-md-8 col-lg-6">
            <form action="{{ route('clubs.store') }}" method="POST">
                @csrf

                <x-input name="name" label="Club name" required />

                <x-input name="slug" label="Slug" required />

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea
                        name="description"
                        id="description"
                        rows="4"
                        class="form-control @error('description') is-invalid @enderror"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <x-input
                    name="capacity"
                    label="Capacity (leave empty for unlimited)"
                    type="number"
                />

                <button type="submit" class="btn btn-primary">Save</button>

                <a href="{{ route('clubs.index') }}" class="btn btn-link">
                    Cancel
                </a>
            </form>
        </div>
    </div>
</x-layout>
