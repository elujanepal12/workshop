@props([
    'name',
    'label',
    'type' => 'text',
    'value' => ''
])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        class="form-control"
    >

    @error($name)
        <span class="error">{{ $message }}</span>
    @enderror
</div>