@props(['label', 'name', 'type' => 'text'])
<div class="form-field">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        @if (! in_array($type, ['password', 'checkbox'])) value="{{ old($name) }}" @endif
        {{ $attributes->merge(['class' => 'form-input']) }}
    >
</div>
