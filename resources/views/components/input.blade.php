@props(['name', 'label','value' => null, 'type' => 'text'])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>

    {{-- old() puts back what the person typed, after a mistake. Extra attributes like "required" arrive in $attributes. --}}
    <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ old($name, $value) }}"
           class="form-control @error($name) is-invalid @enderror" {{ $attributes }}>

    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>