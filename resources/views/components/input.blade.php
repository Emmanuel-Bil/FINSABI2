<div class="form-group mb-3">
    <label>{{ $label }}</label>
    <input type="{{ $type ?? 'text' }}" class="form-control" wire:model="{{ $model }}">
    @error($model) <span class="text-danger">{{ $message }}</span> @enderror
</div>
