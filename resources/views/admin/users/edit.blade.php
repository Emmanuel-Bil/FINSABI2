@extends('adminlte::page')

@section('content')
<div class="container">
    <h2>Attribuer des rôles à : <strong>{{ $user->name }}</strong></h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('users.roles.update', $user) }}">
        @csrf

        <div class="form-group">
            @foreach($roles as $role)
                <div class="form-check">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="roles[]"
                        value="{{ $role->name }}"
                        id="role_{{ $role->id }}"
                        {{ $user->hasRole($role->name) ? 'checked' : '' }}
                    >
                    <label class="form-check-label" for="role_{{ $role->id }}">
                        {{ ucfirst($role->name) }}
                    </label>
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary mt-3">Enregistrer</button>
    </form>
</div>
@endsection
