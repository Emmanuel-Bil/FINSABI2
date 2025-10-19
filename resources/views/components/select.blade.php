<div class="form-group mb-3">
    <label>{{ $label }}</label>
    <select class="form-control" wire:model="{{ $model }}">
        <option value="">-- Sélectionner --</option>
        @foreach($options as $key => $val)
            <option value="{{ $key }}">{{ $val }}</option>
        @endforeach
    </select>
    @error($model) <span class="text-danger">{{ $message }}</span> @enderror
</div>
