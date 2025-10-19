@props([
    'name',
    'label' => '',
    'value' => 1,
    'checked' => false,
    'id' => null,
])

@php
    $inputId = $id ?? $name;
@endphp

<div class="form-check">
    <input
        type="checkbox"
        class="form-check-input"
        id="{{ $inputId }}"
        name="{{ $name }}"
        value="{{ $value }}"
        @if($checked) checked @endif
        {{ $attributes }}
    >
    <label class="form-check-label" for="{{ $inputId }}">
        {{ $label }}
    </label>
</div>
