
<x-layout title="Edit club">
    <h1 class="mb-4">Edit club</h1>

    <div class="row">
        <div class="col-md-8 col-lg-6">
            <form action="{{ route('clubs.update', $club) }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <x-input name="name" label="Club name"
                         :value="$club->name" required />

                <x-input name="slug" label="Slug"
                         :value="$club->slug" required />

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" rows="4"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $club->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <x-input name="capacity" label="Capacity (leave empty for unlimited)"
                         type="number" :value="$club->capacity" />

                <button class="btn btn-primary">Save changes</button>
                <a href="{{ route('clubs.show', $club) }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
</x-layout>
