<div class="form-group">
    @if ($label)
        <label for="{{ $name }}">{{ $label }}</label>
    @endif
    <select name="{{ $name }}" id="{{ $id ?? $name }}" class="form-control" {{ $attributes }}>
        {{ $slot }}
    </select>
</div>
